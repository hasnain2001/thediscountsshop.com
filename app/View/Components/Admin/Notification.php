<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Notification extends Component
{
    public $notification;
    public $notifications;
    public $unreadCount;
    
    /**
     * Create a new component instance.
     */
    public function __construct($notification = null, $notifications = null, $unreadCount = 0)
    {
        $this->notification = $notification;
        $this->notifications = $notifications;
        $this->unreadCount = $unreadCount;
    }
        

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // If notifications not passed, get from auth user
        if (!$this->notifications && auth()->check()) {
            $this->notifications = auth()->user()->notifications->take(5);
            $this->unreadCount = auth()->user()->unreadNotifications()->count();
        }
        
        return view('components.admin.notification');
    }
}