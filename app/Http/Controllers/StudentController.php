<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private $students = [
            ['stdid' => '67319010001','stdname' => 'สมโชค','major' => 'เทคโนโลยีสารสนเทศ',],
            ['stdid' => '67319010002','stdname' => 'สมชัย','major' => 'เทคโนโลยีสารสนเทศ',],
            ['stdid' => '67319010003','stdname' => 'สมหมาย','major' => 'เทคโนโลยีสารสนเทศ',]
        ];
    
    public function index(){
        $students = $this->students;
        return view('students',compact('students'));
    }
    //ส่วนเพิ่มข้อมูล
    public function create(Request $request){
        $newStudent = [
            'stdid' => $request->stdid,
            'stdname' => $request->stdname,
            'major' => $request->major
        ];
        $students = $this->students;
        $students[] = $newStudent;

        return view('students',compact('students'));
    }
    public function delete(Request $request){
        $students = array_filter($this->students,function($s) use ($request){
            return $s['stdid'] != $request->stdid;
        });
        return view('students',compact('students'));
    }
    public function update(Request $request){
        $students = $this->students;
        foreach($students as &$s){
            if($s['stdid']== $request->stdid){
                $s['stdname']== $request->stdname;
                $s['major']== $request->major;
            }
        }
    }
};
