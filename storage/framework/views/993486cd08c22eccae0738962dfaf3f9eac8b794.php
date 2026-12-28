
<?php $__env->startSection('title', 'Link Undangan'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section">
        <div class="section-header">
            <h4 class="page__heading">Link Undangan Serly & Guntur</h4>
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
                            <div class="generatelink row mb-4">
                                <div class="col-lg-12">
                                    <label for="inputNamaPenerima" class="font-weight-bold">Generate Teks Undangan</label>
                                    <div class="input-group mb-2">
                                        <input type="text" id="inputNamaPenerima" class="form-control"
                                            placeholder="Masukkan nama penerima undangan...">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button" onclick="generatePreview()">
                                                <i class="fas fa-magic"></i> Generate
                                            </button>
                                        </div>
                                    </div>
                                    <div id="hasilGenerateWrapper" class="d-none">
                                        <textarea id="hasilTeksUndangan" class="form-control mb-2" rows="10" style="height: 150px;" readonly></textarea>
                                        <button class="btn btn-success btn-sm" type="button"
                                            onclick="copyHasilGenerate(this)">
                                            <i class="fas fa-clipboard"></i> Copy Teks
                                        </button>
                                        <a href="https://wa.me/" class="btn btn-success btn-sm" target="_blank"
                                            rel="noopener noreferrer">
                                            <i class="fab fa-whatsapp"></i> Buka Whatsapp
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mb-4">
                                    <a class="btn btn-primary" data-toggle="collapse" href="#tableKawal"
                                        role="button">Guntur</a>
                                </div>
                            </div>
                            <div id="tableKawal">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Copy teks</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                            $no = 1;
                                        ?>

                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Chopperfix Team</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Chopperfix Team')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>BSP dan Appleland Full Team</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'BSP dan Appleland Full Team')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Grup TKJ 1</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Grup TKJ 1')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Kania</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Kania')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Okta</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Okta')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Nipple Gang</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Nipple Gang')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Trisca dan Partner</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Trisca dan Partner')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Tia dan Suami</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Tia dan Suami')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Azmi dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Azmi dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Tomy dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Tomy dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Tarom dan Partner</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Tarom dan Partner')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Evan dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Evan dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Adit dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Adit dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Doni dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Doni dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Bapak Muhid dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Bapak Muhid dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Dony dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Dony dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Aghis dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Aghis dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Ence Ricky dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Ence Ricky dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Ka Dea dan Suami</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Ka Dea dan Suami')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Irfan dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Irfan dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Edo dan Partner</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Edo dan Partner')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Risky dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Risky dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Obi dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Obi dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>David dan Istri</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'David dan Istri')"><i
                                                        class="fas fa-clipboard"></i></button></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><?php echo e($no++); ?></th>
                                            <td>Endi</td>
                                            <td><button class="btn btn-primary btn-sm"
                                                    onclick="copyUndangan(this, 'Endi')"><i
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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

https://kenikahanku.up.railway.app/${encodeURIComponent(nama)}

Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan untuk hadir dan memberikan doa restu.

Mohon maaf perihal undangan hanya di bagikan melalui pesan ini.

Terima kasih banyak atas perhatiannya.

Wassalamu'alaikum Wr. Wb

Kami yang berbahagia
*Serly & Guntur*`;
        }

        function copyUndangan(button, nama) {
            var icon = button.querySelector('i');
            icon.classList.remove('fa-clipboard');
            icon.classList.add('fa-check');
            const text = generateText(nama);

            navigator.clipboard.writeText(text);
        }

        function generatePreview() {
            const nama = document.getElementById('inputNamaPenerima').value.trim();
            if (!nama) {
                alert('Silakan masukkan nama penerima undangan terlebih dahulu.');
                document.getElementById('inputNamaPenerima').focus();
                return;
            }
            document.getElementById('hasilTeksUndangan').value = generateText(nama);
            document.getElementById('hasilGenerateWrapper').classList.remove('d-none');
        }

        function copyHasilGenerate(button) {
            const textarea = document.getElementById('hasilTeksUndangan');
            if (!textarea.value) return;

            navigator.clipboard.writeText(textarea.value);
            const icon = button.querySelector('i');
            icon.classList.remove('fa-clipboard');
            icon.classList.add('fa-check');
            setTimeout(function() {
                icon.classList.remove('fa-check');
                icon.classList.add('fa-clipboard');
            }, 2000);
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\kenikahanku\resources\views/link.blade.php ENDPATH**/ ?>