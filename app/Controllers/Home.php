<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'judul' => 'Dashboard',
            'page' => 'v_dashbboard',

        ];
        return view('v_template', $data);
    }

     public function viewMap()
    {
        $data = [
            'judul' => 'View Map',
            'page' => 'v_viewmap',

        ];
        return view('v_template', $data);
    }

      public function baseMap()
    {
        $data = [
            'judul' => 'Base Map',
            'page' => 'v_basemap',

        ];
        return view('v_template', $data);
    }

    
      public function marker()
    {
        $data = [
            'judul' => 'Marker',
            'page' => 'v_marker',

        ];
        return view('v_template', $data);
    }
    
      public function circle()
    {
        $data = [
            'judul' => 'Circle',
            'page' => 'v_circle',

        ];
        return view('v_template', $data);
    }

      public function polyline()
    {
        $data = [
            'judul' => 'Polyline',
            'page' => 'v_polyline',

        ];
        return view('v_template', $data);
    }

      public function polygon()
    {
        $data = [
            'judul' => 'Polygon',
            'page' => 'v_polygon',

        ];
        return view('v_template', $data);
    }

      public function geojson()
    {
        $data = [
            'judul' => 'GeoJSON',
            'page' => 'v_geojson',

        ];
        return view('v_template', $data);
    }

    public function getcoordinat()
    {
        $data = [
             'judul' => 'Get Coordinat',
            'page' => 'v_getcoordinat',
    
        ];
        return view('v_template', $data);
    }

    public function getcoordinat2()
    {
        $data = [
             'judul' => 'Get Coordinat 2',
            'page' => 'v_getcoordinat2',
    
        ];
        return view('v_template', $data);
    }

}