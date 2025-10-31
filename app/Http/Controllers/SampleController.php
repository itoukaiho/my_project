<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class SampleController extends Controller {
    public function index( Request $request ) {
        $records = DB::connection('mysql')->select("select * from users");
        $name = $records[0]->name;
       
        $insertResult = DB::connection("mysql")->insert("insert into users (id,name) values (null,'メロン')");

        $deleteResult = DB::connection("mysql")->delete("delete from users where name = 'メロン'");
        dd($deleteResult);
       
        return view("sample/index" , []);
    }
}