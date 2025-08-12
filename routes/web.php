<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TeamsController;

use App\Http\Middleware\IsUserLoggedIn;
use App\Http\Middleware\CheckUserRole;

use App\Models\User;
use App\Models\Team;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('Auth.login', ['name' => 'Samantha']); })->name('login.form');
Route::get('/login', function () { return view('Auth.login', ['name' => 'Samantha']); })->name('login.form');

Route::post('login', [LoginController::class, 'ValidateUser'])->name('login')->middleware('throttle:3,1');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('Dashboard.dashboard');
})->name('dashboard')->middleware(IsUserLoggedIn::class);

/*
|--------------------------------------------------------------------------
|--------------------------------------------------------------------------
*/

Route::middleware(['isUserLoggedIn'])->group(function () {

/*
|--------------------------------------------------------------------------
| Theme Switch
|--------------------------------------------------------------------------
*/
Route::post('/theme-switch', function (Request $request) {
    $theme = $request->input('theme', 'light');
    Session::put('theme', $theme);
    return response()->json(['success' => true, 'theme' => $theme]);
})->name('theme.switch');



/*
|--------------------------------------------------------------------------
| Task Management
|--------------------------------------------------------------------------
*/

Route::middleware('check_user_role:admin,super_admin,hr,manager,team_lead,employee')->group(function(){
Route::get('/task/{status?}', [TaskController::class, 'index'])->name('task');
Route::get('/addtask', function () {
        $users = User::all();
        return view('Task.addtask', compact('users'));
    })->name('addtask');

Route::get('/task/gettaskdataforedit/{id}', [TaskController::class, 'gettaskdataforedit'])->name('gettaskdataforedit');

Route::post('task/save', [TaskController::class, 'addnewtask'])->name('task.save');

Route::put('/task/update/{id}', [TaskController::class, 'updatetask'])->name('task.update');

Route::get('task/get-task-notes/{id}', [TaskController::class, 'gettasknotes'])->name('gettasknotes');
Route::post('task/savenote', [TaskController::class, 'savenote'])->name('savenote');
Route::get('/task/get-task-comments/{id}', [TaskController::class, 'gettaskcomments'])->name('gettaskcomments');
Route::post('task/savecomment', [TaskController::class, 'savecomment'])->name('savecomment');
Route::post('/task/updatestatus', [TaskController::class, 'updatestatus'])->name('updatestatus');
Route::get('task/{status}/{id}', [TaskController::class, 'gettaskdetails'])->name('gettaskdetails');

});
Route::middleware('check_user_role:admin,super_admin,hr,manager,team_lead')->group(function(){

Route::delete('/task/deletetask/{id}', [TaskController::class, 'deletetask'])->name('deletetask');
});



/*
|--------------------------------------------------------------------------
| Team Management
|--------------------------------------------------------------------------
*/
Route::middleware(IsUserLoggedIn::class)->group(function () {
    Route::get('/team', [TeamsController::class, 'index'])->name('team');
    Route::get('/addteam', function () {
        $users = User::all();
        return view('teams.addteam', compact('users'));
    })->name('addteam');
    Route::get('/team/{id}', [TeamsController::class, 'getteamdetails'])->name('getteamdetails');
});

Route::post('team/save', [TeamsController::class, 'addnewteam'])->name('teams.store');
Route::get('/team/getteamdataforedit/{id}', [TeamsController::class, 'getteamdataforedit'])->name('getteamdataforedit');
Route::delete('/team/deleteteam/{id}', [TeamsController::class, 'deleteteam'])->name('deleteteam');
Route::put('/team/update/{id}', [TeamsController::class, 'updateteam'])->name('team.update');

/*
|--------------------------------------------------------------------------
| User Management (with Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['isUserLoggedIn', 'check_user_role:admin,super_admin,hr'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::get('/adduser', [UserController::class, 'openadduserform'])->name('adduser');
    Route::post('user/saveUser', [UserController::class, 'saveuser'])->name('user.save');
    Route::get('/user/getdataforedit/{id}', [UserController::class, 'getdataforedit'])->name('getdataforedit');
    Route::put('/user/update/{id}', [UserController::class, 'updateUser'])->name('user.update');
    Route::delete('/user/deleteuser/{id}', [UserController::class, 'deleteuser'])->name('deleteuser');
    Route::get('/user/{id}', [UserController::class, 'getUserDetails'])->name('getuserdetails');
    Route::post('/user/updatepass/{id}', [UserController::class, 'updatepass'])->name('updatepass');
});

/*
|--------------------------------------------------------------------------
| Project Management
|--------------------------------------------------------------------------
*/
Route::middleware(IsUserLoggedIn::class)->group(function () {
    Route::get('/projects/{status?}', [ProjectController::class, 'index'])->name('project');
    Route::get('/addprojects', function () {
        $users = User::all();
        $teams = Team::all();
        return view('Projects.addprojects', compact('users', 'teams'));
    })->name('addprojects');
});

Route::post('projects/saveProject', [ProjectController::class, 'saveProject'])->name('project.store');
Route::delete('/projects/deleteproject/{id}', [ProjectController::class, 'deleteproject'])->name('deleteproject');
Route::get('/projects/getprjdataforedit/{id}', [ProjectController::class, 'getprjdataforedit'])->name('getprjdataforedit');
Route::put('/projects/update/{id}', [ProjectController::class, 'updateproject'])->name('project.update');
Route::get('/projects/{id}', [ProjectController::class, 'getprojectdetails'])->name('getprojectdetails');

/*
|--------------------------------------------------------------------------
| Calendar & Time Tracking
|--------------------------------------------------------------------------
*/
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::get('/calendar/events', [CalendarController::class, 'getEvents'])->name('calendar.events');

Route::get('/time-track', function () {
    return view('TimeTrack.timetrack');
})->name('time-track')->middleware(IsUserLoggedIn::class);

/*
|--------------------------------------------------------------------------
| Notifications
|--------------------------------------------------------------------------
*/
Route::middleware(IsUserLoggedIn::class)->group(function () {
    Route::get('/notification', function () {
        return view('Notification.notification');
    })->name('notification');

    Route::get('/setting-notification', function () {
        return view('setting.notifications');
    })->name('setting.notifications');
});

Route::get('/notification/read/{id}', function ($id) {
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    return redirect()->back();
})->name('notifications.read');

Route::get('/notification/read-all', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return redirect()->back();
})->name('notifications.readAll');

/*
|--------------------------------------------------------------------------
| Settings & Reports
|--------------------------------------------------------------------------
*/
Route::middleware(IsUserLoggedIn::class)->group(function () {
    Route::get('/setting', function () {
        return view('Setting.setting');
    })->name('setting');

    Route::get('/masters', function () {
        return view('Configuration.masters');
    })->name('masters');

    Route::get('/reports', function () {
        return view('Reports.reports');
    })->name('reports');
});
});