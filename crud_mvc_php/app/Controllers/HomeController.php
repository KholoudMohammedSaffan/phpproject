<?php


class HomeController
{
    public function index()
    {
        //echo $id;
        //require_once(VIEWS.'home.php');
       // echo"This class is: ".__CLASS__." and Method is: ".__METHOD__;
       /*$data['title'] = "Home page";
       $data["content"] = "Content of home page";
       View::load('home',$data);*/
        View::load('home');


    }
}

?>