<?php

namespace App\Http\Controllers;
use App\Models\Work;
use Illuminate\Http\Request;

class workController extends Controller
{
public function create(){
    return view('work');
}

public function store(Request $request){           
    //dd($req);
    $imageName = time().".".$request->img->extension();

    $request->img->move(public_path('images'),$imageName); 
    // image request

    Work::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'tell'=>$request->tell,
        'img'=>$imageName,
    ]);

    return "Data stored sucessfully";
}
public function show(){
$data = work::all();
return view ('show',compact('data'));
}
public function edit($id){

$data = work::find($id);

return view("edit",compact('data'));
}

public function update (Request $request,$id)
{
    $data = work ::find($id);

    $data->name = $request->name;
    $data->email = $request->email;
    $data->tell = $request->tell;

    $data->save();
    return redirect('/show');

}
public function delete($id){
    $data = work::find($id);
    unlink(public_path('images/'.$data->img));
    $data->delete();
    return redirect('/show');
}
}
