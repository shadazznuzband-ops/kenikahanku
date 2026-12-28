@extends('layouts.app')
@section('title', 'Link Undangan')

@section('content')
    <section class="section">
        <div class="section-header">
            <h4 class="page__heading">Link Undangan Bella & Adam</h4>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Cara Menggunakan</h4>
                        </div>
                        <div class="card-body">
                            <p>Untuk <b class="text-success">Whatsapp</b>: Klik Icon <i
                                    class="fab fa-whatsapp text-success"></i> untuk kirim ke WA penerima, <i>Nomor WA
                                    penerima wajib sudah di tambahkan ke kontak</i></p>
                            <p>Untuk <b class="text-danger">Instagram</b>: Klik Icon <i class="far fa-clipboard"></i>
                                untuk copy
                                teks undangan, lalu klik
                                icon <i class="fab fa-instagram text-danger"></i> untuk buka DM IG penerima, <i>IG private
                                    harus sudah saling follow back</i></p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12 mb-4">
                                    <a class="btn btn-primary" data-toggle="collapse" href="#tableKawal"
                                        role="button">Guntur</a>
                                </div>
                            </div>
                            <div class="collapse" id="tableKawal">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Copy teks</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @php
                                            $no = 1;
                                        @endphp

                                        <tr>
                                            <th scope="row">{{ $no++ }}</th>
                                            <td>Rifki dan Kesendiriannya</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Rifki dan Kesendiriannya')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.collapse').on('show.bs.collapse', function() {
                $('.collapse').not(this).collapse('hide');
            });
        });

        function generateText(nama) {
            return `Assalamu'alaikum Wr. Wb
Bismillahirrahmanirrahim. 

Yth. Bapak/Ibu/Saudara/i
${nama}

Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i teman sekaligus sahabat, untuk menghadiri acara Pernikahan kami :

Serly & Guntur

Berikut link undangan kami, untuk info lengkap dari acara bisa kunjungi :

https://kenikahanku-production.up.railway.app/${encodeURIComponent(nama)}

Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan untuk hadir dan memberikan doa restu.

Mohon maaf perihal undangan hanya di bagikan melalui pesan ini.

Terima kasih banyak atas perhatiannya.

Wassalamu'alaikum Wr. Wb

Kami yang berbahagia
*Bella & Adam*`;
        }

        function copyUndangan(button, nama) {
            var icon = button.querySelector('i');
            icon.classList.remove('fa-clipboard');
            icon.classList.add('fa-check');
            const text = generateText(nama);

            navigator.clipboard.writeText(text);
        }

        function openWA(nohp, nama) {
            if (nohp.startsWith("0")) {
                nohp = "62" + nohp.substring(1);
            }

            const text = generateText(nama);
            const encoded = encodeURIComponent(text);

            const url = `https://wa.me/${nohp}?text=${encoded}`;
            window.open(url, '_blank');
        }
    </script>
@endsection
