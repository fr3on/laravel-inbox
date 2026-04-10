<?php

namespace Fr3on\Inbox\Http\Controllers;

use Fr3on\Inbox\Renderers\RendererManager;
use Fr3on\Inbox\Storage\InboxStore;
use Illuminate\Http\Request;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class InboxController extends Controller
{
    public function __construct(
        protected InboxStore $store,
        protected RendererManager $rendererManager
    ) {
        if (! config('inbox.enabled', app()->isLocal())) {
            abort(403, 'Laravel Inbox is disabled in this environment.');
        }

        if ($gate = config('inbox.gate')) {
            Gate::authorize($gate);
        }
    }

    public function index(Request $request)
    {
        $notifications = $this->store->all();
        $activeId = $request->query('id');

        $activeNotification = null;
        if ($activeId) {
            $activeNotification = $this->store->find($activeId);
        } elseif (! empty($notifications)) {
            $activeNotification = $notifications[0];
            $activeId = $activeNotification['id'];
        }

        $preview = null;
        $notifiableAttributes = null;
        $history = [];

        if ($activeNotification) {
            $renderer = $this->rendererManager->find($activeNotification['channel']);
            $preview = [
                'view' => $renderer->view(),
                'data' => $renderer->prepare($activeNotification['payload']),
            ];

            $notifiableAttributes = $this->resolveNotifiableAttributes($activeNotification);

            $history = $this->store->getHistory(
                $activeNotification['notification_class'],
                $activeNotification['notifiable_type'],
                $activeNotification['notifiable_id'],
                $activeNotification['channel']
            );
        }

        return view('inbox::inbox', [
            'notifications' => $notifications,
            'activeId' => $activeId,
            'activeNotification' => $activeNotification,
            'preview' => $preview,
            'notifiableAttributes' => $notifiableAttributes,
            'history' => $history,
        ]);
    }

    protected function resolveNotifiableAttributes(array $notification): ?array
    {
        $type = $notification['notifiable_type'];
        $id = $notification['notifiable_id'];

        if (! $type || ! $id || ! class_exists($type)) {
            return null;
        }

        try {
            $model = $type::find($id);

            return $model ? $model->toArray() : ['error' => 'Model no longer exists in database.'];
        } catch (\Exception $e) {
            return ['error' => 'Could not resolve model: '.$e->getMessage()];
        }
    }

    public function show(string $id)
    {
        $notification = $this->store->find($id);
        if (! $notification) {
            abort(404);
        }

        $renderer = $this->rendererManager->find($notification['channel']);

        return view('inbox::preview', [
            'notification' => $notification,
            'view' => $renderer->view(),
            'data' => $renderer->prepare($notification['payload']),
        ]);
    }

    public function clear()
    {
        $this->store->clear();

        return redirect()->route('inbox.index');
    }

    public function delete(string $id)
    {
        $this->store->delete($id);

        return redirect()->route('inbox.index');
    }

    public function resend(string $id)
    {
        $data = $this->store->find($id);

        if (! $data) {
            abort(404);
        }

        $class = $data['notification_class'];

        if (! class_exists($class)) {
            return back()->with('error', "Notification class {$class} not found.");
        }

        try {
            $notification = new $class;

            $notifiableType = $data['notifiable_type'];
            $notifiableId = $data['notifiable_id'];
            $routing = $data['notifiable_routing'] ?? [];

            $notifiable = null;

            if ($notifiableType === AnonymousNotifiable::class && ! empty($routing)) {
                $channel = key($routing);
                $route = reset($routing);
                $notifiable = Notification::route($channel, $route);
            } elseif ($notifiableType && $notifiableId) {
                $notifiable = $notifiableType::find($notifiableId);
            }

            if ($notifiable) {
                $notifiable->notify($notification);

                return redirect()->route('inbox.index', ['id' => $id])->with('success', 'Notification re-sent!');
            }

            return back()->with('error', 'Could not resolve recipient.');

        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to resend: '.$e->getMessage());
        }
    }
}
