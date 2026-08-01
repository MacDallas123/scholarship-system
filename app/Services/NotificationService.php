<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Application;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(User $user, $title, $message, $type = 'general', $data = null)
    {
        try {
            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'sent_at' => now()
            ]);

            // Send email notification if user has email notifications enabled
            if ($this->shouldSendEmail($user)) {
                $this->sendEmail($user, $title, $message, $data);
            }

            // Send push notification if user has push notifications enabled
            if ($this->shouldSendPush($user)) {
                $this->sendPush($user, $title, $message, $data);
            }

            return $notification;

        } catch (\Exception $e) {
            Log::error('Notification sending failed: ' . $e->getMessage());
            return null;
        }
    }

    public function sendToAll($title, $message, $type = 'general', $data = null)
    {
        $users = User::where('is_active', true)->get();
        
        foreach ($users as $user) {
            $this->send($user, $title, $message, $type, $data);
        }
    }

    public function sendToAdmins($title, $message, $type = 'admin', $data = null)
    {
        $admins = User::where('role', 'admin')->where('is_active', true)->get();
        
        foreach ($admins as $admin) {
            $this->send($admin, $title, $message, $type, $data);
        }
    }

    public function sendToUniversity($universityId, $title, $message, $type = 'university', $data = null)
    {
        $user = User::where('role', 'university')
            ->where('is_active', true)
            ->whereHas('university', function($q) use ($universityId) {
                $q->where('id', $universityId);
            })
            ->first();

        if ($user) {
            $this->send($user, $title, $message, $type, $data);
        }
    }

    public function sendApplicationNotification(Application $application, $type, $title, $message)
    {
        $student = $application->student->user;
        $university = $application->university;

        // Send to student
        $this->send($student, $title, $message, $type, [
            'application_id' => $application->id
        ]);

        // Send to university if applicable
        if ($university) {
            $universityUser = $university->user;
            $this->send($universityUser, $title, $message, $type, [
                'application_id' => $application->id
            ]);
        }
    }

    protected function shouldSendEmail(User $user)
    {
        $preferences = $user->preferences ?? [];
        return isset($preferences['email_notifications']) ? $preferences['email_notifications'] : true;
    }

    protected function shouldSendPush(User $user)
    {
        $preferences = $user->preferences ?? [];
        return isset($preferences['push_notifications']) ? $preferences['push_notifications'] : false;
    }

    protected function sendEmail(User $user, $title, $message, $data)
    {
        // Implement email sending logic
        try {
            Mail::send('emails.notification', compact('title', 'message', 'data'), function($mail) use ($user) {
                $mail->to($user->email)
                    ->subject($title)
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });
        } catch (\Exception $e) {
            Log::error('Email notification failed: ' . $e->getMessage());
        }
    }

    protected function sendPush(User $user, $title, $message, $data)
    {
        // Implement push notification logic (Firebase, OneSignal, etc.)
        // This is a placeholder for push notification integration
    }

    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        return false;
    }

    public function markAllAsRead(User $user)
    {
        return Notification::where('user_id', $user->id)
            ->unread()
            ->update(['read_at' => now()]);
    }

    public function getUnreadCount(User $user)
    {
        return Notification::where('user_id', $user->id)
            ->unread()
            ->count();
    }

    public function getNotifications(User $user, $limit = 10)
    {
        return Notification::where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }
}