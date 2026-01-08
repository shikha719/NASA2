<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Nasa extends MX_Controller
{

    function index()
    {
        $data['title'] = "nasa";
        $data['description'] = "";
        $data['module'] = "nasa";
        $data['view_file'] = "nasa";
       
        echo Modules::run('template/layout2', $data);

    }

    
}