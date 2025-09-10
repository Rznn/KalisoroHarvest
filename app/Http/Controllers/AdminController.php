<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $credetials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        //checking login valid
        if (Auth::attempt($credetials)) {
            return redirect('/admin/dashboard');
        }
        //error
        return redirect()->back()->withErrors(['loginError' => 'Invalid credentials. Please try again.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboard()
    {
        $users = Auth::user();
        $groups = Group::count();
        $groupsall = Group::all();
        $plants = Plant::all();
        $fruit = Plant::where('category_id', 1)->count();
        $fruits = $fruit + 2;
        $vegetable = Plant::where('category_id', 2)->count();
        $vegetables = $vegetable + 8;
        return view('/admin/dashboard', [
            'users' => $users,
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
            'plants' => $plants,
            'groupsall' => $groupsall,
        ]);
    }

    public function group()
    {
        $users = Auth::user();
        $groups = Group::all();
        return view('/admin/group', [
            'users' => $users,
            'groups' => $groups,
        ]);
    }

    public function groupadd()
    {
        $users = Auth::user();
        $groups = Group::all();
        return view('/admin/groupadd', [
            'users' => $users,
            'groups' => $groups,
        ]);
    }

    public function groupaddPost(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'leader' => 'required',
            'phone' => ['required', 'regex:/^62[0-9]{9,13}$/'],
            'address' => 'required',
        ]);

        $groups = new Group();
        $groups->name = $request->name;
        $groups->leader = $request->leader;
        $groups->phone = $request->phone;
        $groups->address = $request->address;
        $groups->save();

        return redirect('/admin/kelompok-tani');
    }

    public function groupedit($id)
    {
        $groups = Group::findOrFail($id);
        $users = Auth::user();
        return view('/admin/groupedit', [
            'users' => $users,
            'groups' => $groups,
        ]);
    }

    public function groupeditPost(Request $request, $id)
    {
        $groups = Group::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'leader' => 'required',
            'phone' => ['required', 'regex:/^62[0-9]{9,13}$/'],
            'address' => 'required',
        ]);

        $groups->name = $request->name;
        $groups->leader = $request->leader;
        $groups->phone = $request->phone;
        $groups->address = $request->address;
        $groups->update();

        return redirect('/admin/kelompok-tani');
    }

    public function groupdelete($id)
    {
        $groups = Group::findOrFail($id);
        $groups->delete();
        return redirect('/admin/kelompok-tani');
    }

    public function fruit()
    {
        $users = Auth::user();
        $fruits = Plant::where('category_id', 1)->get();
        return view('/admin/fruit', [
            'users' => $users,
            'fruits' => $fruits,
        ]);
    }

    public function fruitadd()
    {
        $users = Auth::user();
        $fruits = Plant::where('category_id', 1)->get();
        return view('/admin/fruitadd', [
            'users' => $users,
            'fruits' => $fruits,
        ]);
    }

    public function fruitaddPost(Request $request)
    {
        $fruits = Plant::where('category_id', 1)->get();

        $request->validate([
            'name' => 'required',
            'description_first' => 'required',
            'description_second' => 'required',
            'image_first' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'image_second' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ]);

        $imagefirst = $request->file('image_first');
        $imagefirstName = time(). uniqid().'.'.$imagefirst->getClientOriginalExtension();
        $imagefirst->storeAs('plants', $imagefirstName);

        $imagesecond = $request->file('image_second');
        $imagesecondName = time(). uniqid().'.'.$imagesecond->getClientOriginalExtension();
        $imagesecond->storeAs('plants', $imagesecondName);

        $fruits = new Plant();
        $fruits->name = $request->name;
        $fruits->category_id = 1;
        $fruits->description_first = $request->description_first;
        $fruits->description_second = $request->description_second;
        $fruits->image_first = $imagefirstName;
        $fruits->image_second = $imagesecondName;
        $fruits->save();

        return redirect('/admin/buah-buahan');
    }

    public function fruitedit($id)
    {
        $users = Auth::user();
        $fruits = Plant::findOrFail($id);
        return view('/admin/fruitedit', [
            'users' => $users,
            'fruits' => $fruits,
        ]);
    }

    public function fruiteditPost(Request $request, $id)
    {
        $fruits = Plant::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'description_first' => 'required',
            'description_second' => 'required',
            'image_first' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'image_second' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ]);

        if($request->hasFile('image_first')){
            $extension1 = $request->file('image_first')->getClientOriginalExtension();
            $newfirstName = time(). uniqid().'.'.$extension1;

            Storage::delete('plants/'.$fruits->image_first);

            $request->file('image_first')->storeAs('plants/', $newfirstName);
            $request['image_first'] = $newfirstName;
            $fruits->image_first = $newfirstName;
        }

        if($request->hasFile('image_second')){
            $extension2 = $request->file('image_second')->getClientOriginalExtension();
            $newsecondName = time(). uniqid().'.'.$extension2;

            Storage::delete('plants/'.$fruits->image_second);

            $request->file('image_second')->storeAs('plants/', $newsecondName);
            $request['image_second'] = $newsecondName;
            $fruits->image_second = $newsecondName;
        }

        $fruits->name = $request->name;
        $fruits->category_id = 1;
        $fruits->description_first = $request->description_first;
        $fruits->description_second = $request->description_second;
        if(isset($newfirstName)) {
            $fruits->image_first = $newfirstName;
        }
        if(isset($newsecondName)) {
            $fruits->image_second = $newsecondName;
        }
        $fruits->update();

        return redirect('/admin/buah-buahan');
    }

    public function fruitdelete($id)
    {
        $fruits = Plant::findOrFail($id);
        Storage::delete('plants/'.$fruits->image_first);
        Storage::delete('plants/'.$fruits->image_second);
        $fruits->delete();
        return redirect('/admin/buah-buahan');
    }

    public function vegetable()
    {
        $users = Auth::user();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/admin/vegetable', [
            'users' => $users,
            'vegetables' => $vegetables,
        ]);
    }

    public function vegetableadd()
    {
        $users = Auth::user();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/admin/vegetableadd', [
            'users' => $users,
            'vegetables' => $vegetables,
        ]);
    }

    public function vegetableaddPost(Request $request)
    {
        $vegetables = Plant::where('category_id', 2)->get();

        $request->validate([
            'name' => 'required',
            'description_first' => 'required',
            'description_second' => 'required',
            'image_first' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'image_second' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ]);

        $imagefirst = $request->file('image_first');
        $imagefirstName = time(). uniqid().'.'.$imagefirst->getClientOriginalExtension();
        $imagefirst->storeAs('plants', $imagefirstName);

        $imagesecond = $request->file('image_second');
        $imagesecondName = time(). uniqid().'.'.$imagesecond->getClientOriginalExtension();
        $imagesecond->storeAs('plants', $imagesecondName);

        $vegetables = new Plant();
        $vegetables->name = $request->name;
        $vegetables->category_id = 2;
        $vegetables->description_first = $request->description_first;
        $vegetables->description_second = $request->description_second;
        $vegetables->image_first = $imagefirstName;
        $vegetables->image_second = $imagesecondName;
        $vegetables->save();

        return redirect('/admin/sayuran');
    }

    public function vegetableedit($id)
    {
        $users = Auth::user();
        $vegetables = Plant::findOrFail($id);
        return view('/admin/vegetableedit', [
            'users' => $users,
            'vegetables' => $vegetables,
        ]);
    }

    public function vegetableeditPost(Request $request, $id)
    {
        $vegetables = Plant::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'description_first' => 'required',
            'description_second' => 'required',
            'image_first' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'image_second' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ]);

        if($request->hasFile('image_first')){
            $extension1 = $request->file('image_first')->getClientOriginalExtension();
            $newfirstName = time(). uniqid().'.'.$extension1;

            Storage::delete('plants/'.$vegetables->image_first);

            $request->file('image_first')->storeAs('plants/', $newfirstName);
            $request['image_first'] = $newfirstName;
            $vegetables->image_first = $newfirstName;
        }

        if($request->hasFile('image_second')){
            $extension2 = $request->file('image_second')->getClientOriginalExtension();
            $newsecondName = time(). uniqid().'.'.$extension2;

            Storage::delete('plants/'.$vegetables->image_second);

            $request->file('image_second')->storeAs('plants/', $newsecondName);
            $request['image_second'] = $newsecondName;
            $vegetables->image_second = $newsecondName;
        }

        $vegetables->name = $request->name;
        $vegetables->category_id = 2;
        $vegetables->description_first = $request->description_first;
        $vegetables->description_second = $request->description_second;
        if(isset($newfirstName)) {
            $vegetables->image_first = $newfirstName;
        }
        if(isset($newsecondName)) {
            $vegetables->image_second = $newsecondName;
        }
        $vegetables->update();

        return redirect('/admin/sayuran');
    }

    public function vegetabledelete($id)
    {
        $vegetables = Plant::findOrFail($id);
        Storage::delete('plants/'.$vegetables->image_first);
        Storage::delete('plants/'.$vegetables->image_second);
        $vegetables->delete();
        return redirect('/admin/sayuran');
    }
}
