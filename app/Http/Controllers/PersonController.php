<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Person;

class PersonController extends Controller
{
    public function basic()
    {
      
        $all = DB::select('SELECT * FROM person');

     
        $teachers = DB::select("SELECT * FROM person WHERE role = 'Teacher'");

       
        $students30 = DB::select("SELECT * FROM person WHERE age > 30 AND role = 'Student'");

  
        $teacherCount = DB::select('SELECT COUNT(*) as count FROM person WHERE age > 50 AND role = "Teacher"');

     
        DB::insert("INSERT INTO person (name, birthday, sex, department, role, phone, age) VALUES ('John Doe', '1980-01-01', 'Male', 'Computer Science', 'Teacher', '+1-111-111-1111', 44)");

        
        DB::delete("DELETE FROM person WHERE age > 30 AND role = 'Student'");

       
        DB::delete('DELETE FROM person');

        return view('basic', compact('all', 'teachers', 'students30', 'teacherCount'));
    }

    public function paginate()
{
    
    $all = DB::table('person')->paginate(10);

    
    $teachers = DB::table('person')->where('role', 'Teacher')->paginate(10);

   
    $students30 = DB::table('person')->where('age', '>', 30)->where('role', 'Student')->paginate(10);

   
    $teacherCount = DB::table('person')->where('age', '>', 50)->where('role', 'Teacher')->count();

    
   // DB::table('person')->insert([
     //   'name' => 'John Doe',
       // 'birthday' => '1980-01-01',
       // 'sex' => 'Male',
       // 'department' => 'Computer Science',
       // 'role' => 'Teacher',
       // 'phone' => '+1-111-111-1111',
       // 'age' => 44,
   // ]);

    
   // DB::table('person')->where('age', '>', 30)->where('role', 'Student')->delete();

   
    // DB::table('person')->delete();

    return view('paginate', compact('all', 'teachers', 'students30', 'teacherCount'));
}

public function orm()
{
    
    $all = Person::paginate(10);

    
    $teachers = Person::where('role', 'Teacher')->paginate(10);

    
    $students30 = Person::where('age', '>', 30)->where('role', 'Student')->paginate(10);

    
    $teacherCount = Person::where('age', '>', 50)->where('role', 'Teacher')->count();

    return view('orm', compact('all', 'teachers', 'students30', 'teacherCount'));
}
}

