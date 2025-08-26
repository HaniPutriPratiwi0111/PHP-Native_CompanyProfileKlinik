<?php

class Frontend extends Controller
{
    public function index()
    {
        $data['title'] = 'Klinik Prima Jaya';

        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); 

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami();
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['edukasi'] = $this->model('EdukasiModel')->getAllEdukasi(); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 
        $data['jadwal_medis'] = $this->model('JadwalMedisModel')->getAllJadwalMedis();

        $this->view('frontend/index', $data);
    }

    private function countVisitor()
    {
        $visitorModel = $this->model('VisitorModel');
        $visitorModel->recordVisitor();
    }

    public function edukasi($id)
    { 
        $data['title'] = 'Klinik Prima Jaya';

        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); 

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami(); 
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['edukasi'] = $this->model('EdukasiModel')->getEdukasiById($id); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 

        $this->view('frontend/edukasi', $data);
    }

    public function tentang_kami()
    { 
        $data['title'] = 'Klinik Prima Jaya';

        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); // Total pengunjung

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami(); 
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 

        $this->view('frontend/tentang_kami', $data);
    }

    public function tim_medis($id)
    { 
        $data['title'] = 'Klinik Prima Jaya';

        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); 

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami(); 
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['edukasi'] = $this->model('EdukasiModel')->getEdukasiById($id); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 
        
        $data['jadwal_medis'] = $this->model('JadwalMedisModel')->getAllJadwalMedis();

        $this->view('frontend/tim_medis', $data);
    }

    public function hubungi_kami()
    { 
        $data['title'] = 'Klinik Prima Jaya';

        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); 

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami(); 
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['edukasi'] = $this->model('EdukasiModel')->getEdukasiById($id); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 

        $this->view('frontend/hubungi_kami', $data);
    }

    
public function gallery_event()
    {
        // Tentukan judul halaman dan tampilkan view
        $data['title'] = 'Galeri Event';
        
        $this->countVisitor(); 
        $data['total_visitors'] = $this->model('VisitorModel')->getTotalVisitors(); 

        $data['beranda'] = $this->model('BerandaModel')->getSingleBeranda(); 
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail(); 
        $data['tentang_kami'] = $this->model('TentangKamiModel')->getSingleTentangKami();
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis(); 
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan(); 
        $data['event'] = $this->model('EventModel')->getAllEvent(); 
        $data['edukasi'] = $this->model('EdukasiModel')->getAllEdukasi(); 
        $data['hubungi_kami'] = $this->model('HubungiKamiModel')->getSingleHubungiKami(); 

        $this->view('frontend/gallery_event', $data); // Pastikan 'frontend/gallery_event' sesuai dengan file view
    }  
}
