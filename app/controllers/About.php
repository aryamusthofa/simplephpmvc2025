<?php

class About extends Controller {
    public function page()
    {
        //echo 'About/page';
        $data['judul'] = 'Pages';
        $this->view('templates/header', $data);
        $this->view('about/page');
        $this->view('templates/footer');
    }
    public function index($nama = 'ARMUZZ', $pekerjaan = 'ENGINEERING', $umur = '17')
    {
        //echo "WKWKWKWKK $nama SUKA $pekerjaan. HIDUP SUDAH TERLWEAT $umur TAHUNAN.";
        $data['nama'] = $nama;
        $data['pekerjaan'] = $pekerjaan;
        $data['umur'] = $umur;
        $data['judul'] = 'About Me';
        $this->view('templates/header', $data);
        $this->view('about/index', $data);
        $this->view('templates/footer');
    }
}