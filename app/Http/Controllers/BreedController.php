<?php
namespace App\Http\Controllers;
use App\Models\Breed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class BreedController extends Controller {
 public function index(){return view('breeds.index',['breeds'=>Breed::orderBy('species')->orderBy('name')->get()]);}
 public function create(){return view('breeds.form',['breed'=>new Breed]);}
 public function edit(Breed $breed){return view('breeds.form',compact('breed'));}
 private function validateBreed(Request $request): array {
  return $request->validate(['name'=>'required|string|max:100','species'=>'required|string|max:70','lifespan'=>'nullable|integer|min:1|max:100','care_features'=>'nullable|string|max:10000','description'=>'nullable|string|max:10000','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:3072']);
 }
 public function store(Request $request){$data=$this->validateBreed($request);if($request->hasFile('image')) $data['image']=$request->file('image')->store('breeds','public');Breed::create($data);return redirect()->route('breeds.index')->with('success','Порода добавлена');}
 public function update(Request $request,Breed $breed){$data=$this->validateBreed($request);if($request->hasFile('image')){$path=$request->file('image')->store('breeds','public');if($breed->image)Storage::disk('public')->delete($breed->image);$data['image']=$path;}$breed->update($data);return redirect()->route('breeds.index')->with('success','Порода обновлена');}
 public function destroy(Breed $breed){if($breed->image)Storage::disk('public')->delete($breed->image);$breed->delete();return back()->with('success','Порода удалена');}
}
