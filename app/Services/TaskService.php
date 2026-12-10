<?php
namespace App\Services;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
class TaskService {
 public function changeStatus(Task $task,$user,string $status){return DB::transaction(function() use($task,$user,$status){
 $task=Task::lockForUpdate()->findOrFail($task->id);
 abort_unless($user->role==='ADMIN'||$task->assigned_user_id===$user->id,403);
 if($task->status==='CLOSED') abort(422,'Closed tasks cannot be changed');
 if($task->status==='OVERDUE'||($task->due_date<now()->toDateString()&&$task->status!=='DONE')){
 abort_unless($user->role==='ADMIN'&&$status==='CLOSED',422,'Only an admin can close an overdue task');
 } else {abort_unless(in_array($status,['TODO','IN_PROGRESS','DONE']),422,'Invalid status transition');}
 $task->update(['status'=>$status]);return $task->load('assignee:id,name,email');
 });}
}