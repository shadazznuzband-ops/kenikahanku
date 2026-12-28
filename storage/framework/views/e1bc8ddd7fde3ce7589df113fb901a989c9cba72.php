<div class="modal fade" id="modalbuka" style="text-align: center;" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document" style="border-radius: 36px">
        <div class="modal-content bg-transparent shadow-none"
            style="background-image: url('<?php echo e(asset('image/modal-cover.png')); ?>'); background-size: contain; background-position: center; background-repeat: no-repeat; border: 2px solid #ffffff; border-radius: 36px; overflow: hidden;">
            <div class="modal-body py-5">
                <img src="<?php echo e(asset('image/logo.png')); ?>" alt="logo BA"
                    style="height: 100px; width: 100px; margin-bottom: 10px;">
                <p class="text-white">Kepada Yth.<br>
                    Bapak/Ibu/Saudara/i</p>
                <h1 class="font-utama text-white"
                    style="font-weight: normal; text-shadow: 0 2px 8px rgba(0, 0, 0, 0.80);"><?php echo e($penerima); ?></h1>
                <p class="text-white">Di tempat</p>
                <br>
                <a href="javascript:void(0)" id="openbutton" class="btn btn-outline-white">Buka Undangan</a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\wamp64\www\kenikahanku\resources\views/invitation-fullpic/modal.blade.php ENDPATH**/ ?>