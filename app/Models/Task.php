<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Task extends Model {
 protected $fillable=['project_id','assigned_user_id','title','description','status','priority','due_date'];
 public function assignee(){return $this->belongsTo(User::class,'assigned_user_id');}
 public function project(){return $this->belongsTo(Project::class);}
}