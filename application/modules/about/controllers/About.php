<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class About extends MX_Controller
{

    function index()
    {
        $data['title'] = "news & event";
        $data['description'] = "";
        $data['module'] = "about";
        $data['view_file'] = "about";
        echo Modules::run('template/layout2', $data);
    }

    function choose()
    {
        $data['title'] = "NASA News";
        $data['description'] = "";
        $data['module'] = "about";
        $data['view_file'] = "choose";
        echo Modules::run('template/layout2', $data);
    }
    
    function recent()
    {
        $data['title'] = "recent";
        $data['description'] = "";
        $data['module'] = "about";
        $data['view_file'] = "recent";
        echo Modules::run('template/layout2', $data);
    }
    
}
