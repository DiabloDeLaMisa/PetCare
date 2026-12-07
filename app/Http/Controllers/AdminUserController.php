<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class AdminUserController extends Controller {
 public function index(){return view('admin.users',['users'=>User::orderBy('name')->paginate(20)]);}
 public function update(Request $request,User $user){$data=$request->validate(['role'=>['required',Rule::in(['admin','support','user'])]]);if($user->id===$request->user()->id && $data['role']!=='admin')return back()->withErrors(['role'=>'Нельзя лишить себя прав администратора']);$user->forceFill($data)->save();return back()->with('success','Роль обновлена');}
}
