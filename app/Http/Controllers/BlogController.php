<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function blog()
    {
        $artikel = [
            [
                'judul' => 'Mendobrak Tradisi Pingitan Kolonial',
                'tanggal' => '1892-1903',
                'ringkasan' => 'Menjadi salah satu perempuan bangsawan Jawa pertama yang berani mengkritik adat pingitan, poligami, dan kawin paksa melalui pemikiran kritisnya.',
            ],
            [
                'judul' => 'Membuka Jaringan Korespondensi Internasional',
                'tanggal' => '1899-1904',
                'ringkasan' => 'Berhasil membangun jaringan komunikasi dengan para intelektual dan aktivis pergerakan di Belanda (seperti Rosa Abendanon dan Stella Zeehandelaar) untuk menyuarakan kondisi perempuan pribumi.',
            ],
            [
                'judul' => 'Mendirikan Sekolah Wanita Pertama',
                'tanggal' => '1903',
                'ringkasan' => 'Berhasil mendirikan sekolah khusus perempuan di Jepara (sebelum menikah) dan di Rembang dengan dukungan suaminya, yang mengajarkan baca-tulis, kerajinan tangan, dan budi pekerti.',
            ],
            [
                'judul' => 'Mengenalkan Ukiran Jepara ke Dunia',
                'tanggal' => '1898-1904',
                'ringkasan' => 'Membantu mempromosikan dan menjual kerajinan ukiran kayu karya pengrajin lokal Jepara ke Batavia hingga Belanda, sehingga menaikkan taraf ekonomi para pengrajin pada masa itu.',
            ],
            [
                'judul' => 'Penerbitan Buku Monumental',
                'tanggal' => '1911',
                'ringkasan' => 'Pemikiran-pemikirannya berhasil dibukukan oleh J.H. Abendanon dengan judul Door Duisternis tot Licht (1911), yang kemudian diterjemahkan oleh Armijn Pane menjadi buku legendaris "Habis Gelap Terbitlah Terang" (1922). Buku ini menjadi pemicu bangkitnya gerakan perempuan di Indonesia.',
            ],
            [
                'judul' => 'Penyebaran Sekolah Kartini secara Masif',
                'tanggal' => '1912',
                'ringkasan' => 'Inspirasi perjuangannya mendorong keluarga Van Deventer mendirikan Yayasan Kartini pada tahun 1912, yang kemudian berhasil membangun Sekolah Kartini di berbagai kota besar seperti Semarang, Batavia, Surabaya, Yogyakarta, Malang, hingga Madiun.',
            ],
            [
                'judul' => 'Gelar Pahlawan Nasional Indonesia',
                'tanggal' => '1964',
                'ringkasan' => 'Secara resmi dianugerahi gelar Pahlawan Kemerdekaan Nasional oleh Presiden Soekarno melalui Keputusan Presiden RI No. 108 Tahun 1964.',
            ],
            [
                'judul' => 'Penetapan Hari Nasional',
                'tanggal' => '1964',
                'ringkasan' => 'Hari lahirnya, 21 April, ditetapkan secara resmi sebagai Hari Kartini yang diperingati secara nasional setiap tahun di Indonesia untuk merayakan emansipasi wanita.',
            ],
        ];

        return view('blog', ['artikel' => $artikel]);
    }
}
