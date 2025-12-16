<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class not extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model("not_model");
    }

    public function ekle()
    {
        $this->load->view("not/form");
    }

    public function kaydet()
    {
        $ogrenci = $this->input->post("ogrenci_adi");
        $ders = $this->input->post("ders_adi");
        $vize = $this->input->post("vize");
        $final = $this->input->post("final");

        // Hesaplama
        $gecme = ($vize * 0.4) + ($final * 0.6);

        // Veritabanına kaydet
        $data = array(
            "ogrenci_adi" => $ogrenci,
            "ders_adi"    => $ders,
            "vize"        => $vize,
            "final"       => $final,
            "gecme_notu"  => $gecme
        );

        $this->not_model->ekle($data);

        // Sonucu view ile göster
        $veri["ogrenci"] = $ogrenci;
        $veri["ders"]    = $ders;
        $veri["vize"]    = $vize;
        $veri["final"]   = $final;
        $veri["gecme"]   = $gecme;

        $this->load->view("not/sonuc", $veri);
    }
}