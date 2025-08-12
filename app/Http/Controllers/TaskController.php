<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\SubTask;
use App\Models\User;
use App\Models\TaskComment;
use App\Models\TaskNote;
use Carbon\Carbon;
// use Illuminate\Notifications\Notifiable;
use App\Notifications\TaskAssigned;
use Yajra\DataTables\Facades\DataTables;
use App\Events\TaskAssigned as NewTaskAssigned;

class TaskController extends Controller
{
    // use Notifiable;
    
    public function sendNotification(Request $request){

        $userId = $request->user_id ?? 5;
        $message = $request->message ?? "You have new noitification";
        broadcast(new NewTaskAssigned($userId,$message));
        return redirect()->back()->with('success',"notification sent to user {$userId}.");
    }

   public function index(Request $request, $status = null)
    {
    if ($request->ajax()) {
      $UserId = Auth::id();
      if(userHasRole('Admin','Super Admin','HR','Manager','Team Lead')){
        if($status !='all' && $status != null){$tasks = Task::where('status',$status)->get();}
        else{$tasks = Task::with('subTasks')->get();
      }
    }else{
        if($status !='all' && $status != null){
            $tasks = Task::where('status',$status)
            ->where('assign_to',$UserId)->get();
        }
        else{$tasks = Task::with('subTasks')->where('assign_to',$UserId)->get();
        }
    }
        

        if ($tasks ==null) {
            return response()->json([
                'status' => 'success',
                'message' => 'No tasks found'
            ]);
        }
                                                                                                                                                                                                            
        return DataTables::of($tasks)
             
            ->addColumn('action', function ($row) use ($UserId) { // Pass $UserId explicitly using "use"
                $action = '<div class="actions">';
                $action .= '
                    <a href="#" class="viewTask" data-id="' . $row->id . '" data-status="'.$row->status.'"><i class="fa-regular fa-eye"></i></a>
                    <a href="' . route('gettaskdataforedit', ['id' => $row->id]) . '" class="editTask" data-id="' . $row->id . '"><i class="fa-solid fa-pen-to-square text-warning"></i></a>
                    <a href="#" data-task-id="' . $row->id . '" data-user-id="' . $UserId . '" class="addnote"><i class="fa fa-sticky-note text-primary"></i></a>
                    <a href="#" data-id="' . $row->id . '" class="addcomment"><i class="fa fa-commenting text-success"></i></a>
                ';
                if(!userHasRole('Employee')){
                 $action .='<a href="' . route('deletetask', ['id' => $row->id]) . '"  data-id="' . $row->id . '" class="deletetask"><i class="fa-solid fa-trash text-danger"></i></a>';
                }  
                $action .= '</div>';
                return $action ;
            })
            
            ->rawColumns(['action'])
            ->make(true);
    }

    return view('Task/task');
    }

    public function addnewtask(Request $request)
    {
        $UserId = Auth::id();
        try {
            $validate = $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
                'starttime' => 'required|date',
                'endtime' => 'required|date',
                'deadline' => 'required|date',
                'status' => 'required|string|in:pending,completed,inprogress,overdue,upcoming',
                'category' => 'required|string',
                'priority' => 'required|string|in:low,medium,high',
                'recurring_task' => 'required|string',
                'assign_to' => 'required',
                'subtask' => 'required',

            ]);
            $task = Task::create([
                'name'=>$validate['title'],
                'description'=>$validate['description'],
                'starttime'=>$validate['starttime'],
                'endtime'=>$validate['endtime'],
                'deadline'=>$validate['deadline'],
                'status'=>$validate['status'],
                'category'=>$validate['category'],
                'priority'=>$validate['priority'],
                'assign_to'=>$validate['assign_to'],

                'recurring_task'=>$validate['recurring_task']
            ]);
            // Check if $task is created
            if ($task) {
                $subtask = implode(", ", (array) $validate['subtask']);
                    SubTask::create([
                    'title' => $subtask, 
                    'task_id' => $task->id, 
                    'created_by'=>$UserId,
                    'updated_by'=>$UserId,
                ]);
            } else {
                return response()->json(['error' => 'Task creation failed'], 500);
            }
            $employee = User::find($validate['assign_to']);
            if ($employee) {
               broadcast(new NewTaskAssigned($employee->id, 'New task assigned: ' . $task->name));

                return redirect()->back()
                    ->with('success', "Notification sent to user {$employee->id}.");

                $employee->notify(new TaskAssigned([
                    'task_id'     => $task->id,
                    'title'       => $task->name,
                    'assigned_at' => now(),
                    'assign_to'   => $employee->id
                ]));
            }
            return redirect()->route('task')->with('success', 'Task added successfully!');

        } catch (\Exception $e) {
            dd($e->getMessage());  // If there's an error, it will show here
        }
        

    }

    public function gettaskdataforedit($id)
    {
        $task = Task::with('subTasks')->findOrFail($id);
        $users = User::all(); 
        $task->starttime = Carbon::parse($task->starttime)->format('Y-m-d');
        $task->endtime = Carbon::parse($task->endtime)->format('Y-m-d');
        $task->deadline = Carbon::parse($task->deadline)->format('Y-m-d');
        // dd($task);
        return view('Task.updatetask', compact('task','users'));
    }
    public function deletetask($id)
    {
        $task = Task::findorFail($id);
        $task->delete();
        return response()->json(['message'=>'Task deleted successfully']);
    }

    public function gettaskdetails($status, $id)
    {   
        $task = Task::findorFail($id);
        return response()->json($task); 
    }

    public function updatestatus(Request $request){
        $validate = $request->validate([
            'taskids' => 'required', // Ensure task exists
            'status' => 'required|string', // Adjust statuses as needed
        ]);
    
        $task = Task::where('id', $validate['taskids'] )->update(['status' => $validate['status'] ]);
        if ($task) {
            return redirect()->route('task')->with('success', 'Task updated successfully!');
        } else {
            return redirect()->route('task')->with('error', 'Failed to update task!');
        }

    }
    
    public function updatetask($id, Request $request)
    {
        $UserId = Auth::id();
        try {
            $validate = $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
                'starttime' => 'required|date',
                'endtime' => 'required|date',
                'deadline' => 'required|date',
                'status' => 'required|string|in:pending,completed,inprogress,overdue,upcoming',
                'category' => 'required|string|in:development,design,testing',
                'priority' => 'required|string|in:low,medium,high',
                'recurring_task' => 'required|string',
                'assign_to' => 'required',
                'subtask' => 'required',

            ]);
            $taskdata = [
                'name'=>$validate['title'],
                'description'=>$validate['description'],
                'starttime'=>$validate['starttime'],
                'endtime'=>$validate['endtime'],
                'deadline'=>$validate['deadline'],
                'status'=>$validate['status'],
                'category'=>$validate['category'],
                'priority'=>$validate['priority'],
                'assign_to'=>$validate['assign_to'],

                'recurring_task'=>$validate['recurring_task']
            ];
            $task = Task::Where('id',$id)->update($taskdata);
            // dd($validate);
            if ($task) {
                $checkIsExists = SubTask::Where('task_id',$id)->get();
                // dd($checkIsExists);
                if($checkIsExists->isNotEmpty()){
                $subtask = implode(", ", (array) $validate['subtask']);
                    $subtask = [
                    'title' => $subtask, 
                    'created_by'=>$UserId,
                    'updated_by'=>$UserId,
                ];
                SubTask::Where('task_id',$id)->update($subtask);
            }  
            else{ 
            $subtask = implode(", ", (array) $validate['subtask']);
                    SubTask::create([
                        'title' => $subtask, 
                        'task_id' => $id, 
                        'created_by'=>$UserId,
                ]);
            }
            } else {
                return response()->json(['error' => 'Task updation failed'], 500);
            }
            return redirect()->route('task')->with('success', 'Task updated successfully!');

        } catch (\Exception $e) {
            dd($e->getMessage());  
        }
        

    }

    public function gettasknotes($id)
    {
        
        $UserId = Auth::id();
        $tasknotes = TaskNote::Where('task_id',$id)
                    // ->where('user_id', $UserId) 
                    ->join('users', 'task_notes.user_id', '=', 'users.id')
                    ->select('task_notes.*', 'users.name as user_name')
                    ->orderBy('task_notes.created_at', 'desc')
                    ->get();

        return response()->json($tasknotes);
    }

    public function gettaskcomments($id){
        $UserId = Auth::id();
        $taskcomment = TaskComment::Where('task_id',$id)
                    // ->where('user_id', $UserId) 
                    ->join('users', 'task_comments.user_id', '=', 'users.id')
                    ->select('task_comments.*', 'users.name as user_name')
                    ->orderBy('task_comments.created_at', 'desc')
                    ->get();
        return response()->json($taskcomment);
    }
    public function savenote(Request $request)
    {
       $UserId =  Auth::id();
       $validate = $request->validate([
        'note'=>'required|string',
        'task_id'=>'required',
       ]);

       $noteddata = TaskNote::create([
        'note'=>$validate['note'],
        'task_id'=>$validate['task_id'],
        'user_id'=>$UserId
       ]);
       if($noteddata){
       return redirect()->route('task')->with('success', 'Noted added successfully!');
       }
    }

    public function savecomment(Request $request)
    {    
        $UserId = Auth::id();
    
        $validate = $request->validate([
            'comments' => 'required|string',
            'taskid' => 'required', 
        ]);

        $commentdata = TaskComment::create([
            'comments' => $validate['comments'],
            'task_id' => $validate['taskid'],
            'user_id' => $UserId
        ]);
        if ($commentdata) {
            return redirect()->route('task')->with('success', 'Comments added successfully!');
        }
    }


    
}