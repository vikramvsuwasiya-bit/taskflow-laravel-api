<?php
namespace App\Http\Controllers;
use App\Models\{Project,Task,User};
use App\Services\TaskService;
use Illuminate\Http\Request;
class ProjectController {
 private function admin(Request $r){abort_unless($r->user()->role==='ADMIN',403);}
 private function scope(Request $r){$q=Project::query();if($r->user()->role!=='ADMIN')$q->whereHas('tasks',fn($t)=>$t->where('assigned_user_id',$r->user()->id));return $q;}
 public function index(Request $r){return response()->json(['data'=>$this->scope($r)->withCount(['tasks'=>fn($q)=>$r->user()->role==='ADMIN'?$q:$q->where('assigned_user_id',$r->user()->id)])->latest()->get()]);}
 public function show(Request $r,Project $project){$p=$this->scope($r)->findOrFail($project->id);$p->load(['tasks'=>fn($q)=>$q->when($r->user()->role!=='ADMIN',fn($q)=>$q->where('assigned_user_id',$r->user()->id))->with('assignee:id,name,email')->orderBy('due_date')]);return response()->json(['data'=>$p]);}
 public function store(Request $r){$this->admin($r);return response()->json(['data'=>Project::create($r->validate(['name'=>'required|string|max:150','description'=>'nullable|string|max:5000']))],201);}
 public function update(Request $r,Project $project){$this->admin($r);$project->update($r->validate(['name'=>'required|string|max:150','description'=>'nullable|string|max:5000']));return response()->json(['data'=>$project]);}
 public function destroy(Request $r,Project $project){$this->admin($r);$project->delete();return response()->json(['data'=>null]);}
 public function users(Request $r){$this->admin($r);return response()->json(['data'=>User::where('role','USER')->get(['id','name','email'])]);}
 public function tasks(Request $r){return response()->json(['data'=>Task::with(['assignee:id,name,email','project:id,name'])->when($r->user()->role!=='ADMIN',fn($q)=>$q->where('assigned_user_id',$r->user()->id))->orderBy('due_date')->get()]);}
 public function createTask(Request $r,Project $project){$this->admin($r);$data=$r->validate(['title'=>'required|string|max:150','description'=>'nullable|string|max:5000','priority'=>'required|in:LOW,MEDIUM,HIGH','due_date'=>'required|date_format:Y-m-d','assigned_user_id'=>'required|exists:users,id']);abort_unless(User::find($data['assigned_user_id'])->role==='USER',422,'Choose a user');$data['status']=$data['due_date']<now()->toDateString()?'OVERDUE':'TODO';return response()->json(['data'=>$project->tasks()->create($data)->load('assignee:id,name,email')],201);}
 public function status(Request $r,Task $task,TaskService $service){$data=$r->validate(['status'=>'required|in:TODO,IN_PROGRESS,DONE,CLOSED']);return response()->json(['data'=>$service->changeStatus($task,$r->user(),$data['status'])]);}
}