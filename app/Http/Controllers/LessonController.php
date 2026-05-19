<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('teacher.index');
    }

    public function draft(){
        return view('teacher.draft');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.create-lesson');
    }

    public function dll(){
        return view('teacher.submitted-dll');
    }
    
    public function approved() {
        return view('teacher.approved-lesson');
    }

    public function archive(){
        return view('teacher.archive');
    }

    public function notifications(){
        return view('notifications.index');
    }
    public function settings(){
        return view('teacher.settings');
    }
    public function approvalQueue(){
        return view('head.approvalqueue');
    }

}
