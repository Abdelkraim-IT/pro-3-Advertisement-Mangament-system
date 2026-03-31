<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Comment;

class CommentRepliedNotification extends Notification
{
    use Queueable;

    protected $reply;

    public function __construct(Comment $reply)
    {
        $this->reply = $reply;
    }

    public function via($notifiable)
    {
        return ['database']; 
    }

    public function toDatabase($notifiable)
    {
          return [
            'title'      => 'تم الرد على تعليقك',
            'message'    => $this->reply->user->name . ' قام بالرد على تعليقك.',
            'reply_id'   => $this->reply->id,
            'comment_id' => $this->reply->parent_id, 
            'user_id'    => $this->reply->user_id,
            'url'        => url('/comments/' . $this->reply->parent_id),
        ];
    }
}

