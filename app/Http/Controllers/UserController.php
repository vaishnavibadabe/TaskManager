<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\Designation;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index(Request $request, $status = null)
    {

       if ($request->ajax()) {
        $users = User::with('position','department','role','designation')->get();
         return DataTables::of($users)
         ->addColumn('photo', function ($row) {
            if ($row->photo) {
                return '<img src="' . asset('storage/uploads/employees/' . $row->photo) . '" 
                    alt="User Photo" style="width: 40px; height: 40px; margin:auto; display:block; border-radius: 50%;">';
            }
            return '<span class="text-muted">No Photo</span>';
        })
        
            ->addColumn('department',function($row){
                return $row->department ? $row->department->name : '-';
            })
            ->addColumn('designation',function($row){
                return $row->designation ? $row->designation->name : '-';
            })
            ->addColumn('role',function($row){
                return $row->role ? $row->role->name : '-';
            })
            ->addColumn('action', function ($row) {
                return '
                
                    <div class="actions"><a href="#" class="viewUser " data-id="' . $row->id . '"><i class="fa-regular fa-eye"></i></a>
                    <a href="' . route('getdataforedit', ['id' => $row->id]) . '" class="editUser" data-id="' . $row->id . '"><i class="fa-solid fa-pen-to-square text-warning"></i></a>
                    <a href="' . route('deleteuser', ['id' => $row->id]) . '"  data-id="' . $row->id . '" class="deleteuser"><i class="fa-solid fa-trash text-danger"></i></a>
                    <a href="#"  data-id="' . $row->id . '" class="updatepassword"><i class="fa fa-unlock-alt text-dark"></i></a></div>';
            })
            
            ->rawColumns(['action','photo']) 
            ->make(true);
    }

    return view('Users/user');
    }

    public function saveuser(Request $request)
    {
        //dd($request);

            $validate = $request->validate([
                "name"=>'required|string',
                "email"=>'required|email',
                "phone_number"=>'required',
                "designation"=>'required',
                "department"=>'required',
                "position"=>'required',
                "status"=>'required',
                "joining_date"=>'required | date',
                "photo"=>'required',
                "address"=>'required',
                "role"=>'required',
            ]);

           
             if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = time() . '_' . $file->getClientOriginalName(); // Create unique file name
                $path = $file->storeAs('uploads/employees', $filename, 'public'); // Store file in public/uploads/users
                $validate['photo'] = $filename; // Save path to validated data
            }

            //dd($filename);
           $user = User::create([
                'name'=>$validate['name'],
                'email'=>$validate['email'],
                'phone_number'=>$validate['phone_number'],
                'designation_id'=>$validate['designation'],
                'department_id'=>$validate['department'],
                'position_id'=>$validate['position'],
                'status'=>$validate['status'],
                'joining_date'=>$validate['joining_date'],
                'photo'=>$filename,
                'address'=>$validate['address'],
                'password' => Hash::make('password123'),
                'role_id'=>$validate['role']
            ]);
            return redirect()->route('user')->with('success', 'User added successfully!');
    }

    public function getdataforedit($id)
    {
        $user = User::findOrFail($id);
        $department = Department::all();
        $position = Position::all();
        $designation = Designation::all();
        $role = Role::all();

        return view('Users.updateuser', compact('user', 'department', 'position', 'designation', 'role'));
    }

    public function openadduserform(){
        $users = User::all();
        $department = Department::all();
        $position = Position::all();
        $designation = Designation::all();
        $role = Role::all();
        return view('Users.adduser', compact('department','position','designation','role'));
    }
    public function updateUser($id, Request $request)
    {
        $validate = $request->validate([
            "name"=>'required|string',
            "email"=>'required|email',
            "phone_number"=>'required',
            "designation"=>'required',
            "department"=>'required',
            "position"=>'required',
            "status"=>'required',
            "joining_date"=>'required | date',
            "photo"=>'nullable|image|mimes:jpeg,png,jpg|max:2048',  
            "address"=>'required',
            "role"=>'required'
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName(); // Create unique file name
            $path = $file->storeAs('uploads/employees', $filename, 'public'); // Store file in public/uploads/users
            $validate['photo'] = $filename; // Save path to validated data
        }
        $validate['designation_id'] = $validate['designation'];
        $validate['department_id'] = $validate['department'];
        $validate['position_id'] = $validate['position'];
        $validate['role_id'] = $validate['role'];
        unset($validate['designation'], $validate['department'], $validate['position'], $validate['role']);

        User::where('id',$id)
            ->update($validate);

        return redirect()->route('user')->with('success', 'User updated successfully!');


    }
    public function updatepass($id, Request $request)
    {

        $req =  $request->all();
        
        $data = ['password'=>Hash::make($req['password'])];
            User::where('id',$id)->update($data);

        return redirect()->route('user')->with('success', 'User updated successfully!');

    }

    public function deleteuser($id)
    {
        $user = User::findorFail($id);
        $user->delete();
        return response()->json(['message'=>'User deleted successfully']);
    }

    public function getUserDetails($id)
    {
        $users = User::with('position','department','role','designation')->findorFail($id);
        return response()->json($users); 
    }
}
