<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;
use App\Models\Members;

class NewMemberForApproval implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $count;

    public function __construct()
    {
        // Replace with actual query if needed
        $this->count = 3;//Members::where('member_status_id', 3)->count();
    }

    public function broadcastOn()
    {
        return new Channel('members-approval'); 
    }

    public function broadcastAs()
    {
        return 'NewMemberForApproval'; 
    }

    public function broadcastWith()
    {
        return [
            'count' => $this->count,
        ];
    }
}