<div>
    <!-- Contact Start -->
    <div class="py-5 container-fluid contact">
        <div class="mx-auto mb-5 text-center section-header wow fadeInUp" data-wow-delay="0.1s"
            style="max-width: 500px;">
            <h1 class="mb-3 display-5">Contact Us</h1>
            {{-- <p>Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor
                duo.</p> --}}
        </div>
        <div class="container py-5">
            <div class="p-5 rounded bg-light">
                <div class="row g-4">

                    <div class="col-12 wow fadeInUp">
                        <div class="mx-auto text-center" style="max-width: 700px;">
                            <h1 class="text-primary">Get in touch</h1>
                            {{-- <p class="mb-4">
                                The contact form is currently inactive. Get a functional and working contact form with
                                Ajax & PHP in a few minutes. Just copy and paste the files, add a little code and you're
                                done. <a href="https://htmlcodex.com/contact-form" target="_blank">Download Now</a>.
                            </p> --}}

                        </div>
                    </div>
                    <div class="col-lg-12 wow fadeInUp">
                        <div class="rounded h-100">
                            <iframe class="rounded w-100"
                                src="https://www.google.com/maps/embed?pb=!3m2!1ses-419!2scu!4v1758375141309!5m2!1ses-419!2scu!6m8!1m7!1sadYXXA2x96O6xHDkTinRtA!2m2!1d30.451528955507435!2d-97.66750604427499!3f280.5624!4f0!5f0.7820865974627469"
                                frameborder="0" style="height: 400px;border:0" allowfullscreen loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <form wire:submit.prevent="send" class="space-y-4 wow fadeInLeft">
                            @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            <input type="text" class="py-3 mb-4 border-0 w-100 form-control" placeholder="Your Name"
                                wire:model="name" id="name" name="name">

                            @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            <input type="email" class="py-3 mb-4 border-0 w-100 form-control"
                                placeholder="Enter Your Email" wire:model="email">

                            @error('message') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            <textarea class="mb-4 border-0 w-100 form-control" rows="5" placeholder="Your Message"
                                wire:model="message"></textarea>

                            <button type="submit"
                                class="flex items-center justify-center gap-2 py-3 bg-white w-100 btn border-secondary text-primary">
                                <!-- Texto cambia cuando se está cargando -->
                                <span wire:loading.remove wire:target="send">{{ __('store.btn_enviar') }}</span>
                                <span wire:loading wire:target="send"
                                    class="w-5 h-5 border-2 border-white rounded-full animate-spin border-t-transparent"></span>
                                <span wire:loading.remove wire:target="send"> </span>

                                <!-- Texto "Enviando..." visible solo durante el envío -->
                                <span wire:loading wire:target="send" class="ml-2">{{ __('store.btn_enviando')
                                    }}...</span>
                            </button>
                        </form>
                        @if(session()->has('success'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                            class="relative px-4 py-3 text-white bg-green-500 rounded" role="alert" aria-live="polite">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if(session()->has('error'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                            class="relative px-4 py-3 text-white bg-red-500 rounded" role="alert" aria-live="polite">
                            {{ session('error') }}
                        </div>
                        @endif
                    </div>
                    <div class="col-lg-5 wow fadeInRight">
                        <div class="p-4 mb-4 bg-white rounded d-flex">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Address</h4>
                                <p class="mb-2">15600 Marsha St, Austin, TX 78728</p>
                            </div>
                        </div>
                        <div class="p-4 mb-4 bg-white rounded d-flex">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Mail Us</h4>
                                <p class="mb-2">cubangroceries@gmail.com</p>
                            </div>
                        </div>
                        <div class="p-4 bg-white rounded d-flex">
                            <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telephone</h4>
                                <p class="mb-2">8328979411</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
</div>