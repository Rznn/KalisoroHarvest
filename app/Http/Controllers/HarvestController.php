<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Plant;
use Illuminate\Http\Request;

class HarvestController extends Controller
{
    public function index()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('landing', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function category()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('category', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function fruit()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('fruit', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function vegetable()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('vegetable', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function place()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('place', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function contact()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('contact', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function strawberry()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/buah-buahan/strawberry', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function coffee()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/buah-buahan/coffee', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function bawangputih()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/bawang-putih', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function bawangmerah()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/bawang-merah', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function daunbawang()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/daun-bawang', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function sawihijau()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/sawi', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function kol()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/kol', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function wortel()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/wortel', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function buncis()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/buncis', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function kacangkoro()
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        return view('/sayuran/kacang-koro', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
        ]);
    }

    public function viewfruit($id)
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        $pl = Plant::findOrFail($id);
        return view('/sayuran/view', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
            'pl' => $pl,
        ]);
    }

    public function viewvegetable($id)
    {
        $groups = Group::all();
        $fruits = Plant::where('category_id', 1)->get();
        $vegetables = Plant::where('category_id', 2)->get();
        $pl = Plant::findOrFail($id);
        return view('/sayuran/view', [
            'groups' => $groups,
            'fruits' => $fruits,
            'vegetables' => $vegetables,
            'pl' => $pl,
        ]);
    }
}
