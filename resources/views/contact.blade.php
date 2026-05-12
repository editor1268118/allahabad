<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')
    <title>Contact Us | ThePrayagraj.in</title>
    
    <style>
        .info-panel {
            background: var(--ink);
            color: #fff;
            padding: 60px 50px;
        }
        .info-panel h2 { color: #fff; font-weight: 900; margin-bottom: 40px; }
        .info-item-icon {
            width: 50px; height: 50px;
            background: rgba(255,255,255,0.1);
            color: var(--red);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .contact-card {
            border-radius: 32px;
            margin-top: -80px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            border: 1px solid var(--border);
            overflow: hidden;
            background: #fff;
        }
        .map-frame {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.15);
            margin-top: 40px;
        }
    </style>
</head>

<body style="background-color:#f8fafc;">
    <x-header/>

    <div class="internal-hero">
        <div class="container">
            <h1>Get In Touch</h1>
            <p>Have questions about Prayagraj? We're here to help. Reach out to our team today.</p>
        </div>
    </div>

    <section class="py-5" style="padding-bottom: 120px;">
        <div class="container">
            <div class="contact-card">
                <div class="row g-0">
                    <div class="col-lg-5 info-panel">
                        <h2>Contact Information</h2>
                        
                        <div class="d-flex align-items-center gap-4 mb-5">
                            <div class="info-item-icon">
                                <i class="fa fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="text-white fw-bold mb-1">Our Location</h5>
                                <p class="text-white opacity-75 m-0" style="font-size: 0.95rem;">Civil Lines, Allahabad, UP, INDIA</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-4 mb-5">
                            <div class="info-item-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="text-white fw-bold mb-1">Email Us</h5>
                                <p class="text-white opacity-75 m-0" style="font-size: 0.95rem;">thepryj@gmail.com</p>
                            </div>
                        </div>

                        <div class="map-frame">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115330.43462063557!2d81.80158454999999!3d25.40226375!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1725132049767!5m2!1sen!2sin" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>

                    <div class="col-lg-7 p-5">
                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-4 mb-5 d-flex align-items-center gap-3" style="background: #e8f5e9; color: #2e7d32;">
                                <i class="fa fa-check-circle fa-lg"></i> 
                                <span class="fw-bold">{{ session('success') }}</span>
                            </div>
                        @endif

                        <h2 class="section-title-alt mb-5">Send a Message</h2>
                        <form action="{{url('contact')}}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="fl-label">Full Name *</label>
                                    <input type="text" name="name" class="fl-input" placeholder="John Doe" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fl-label">Phone Number</label>
                                    <input type="text" name="phone" class="fl-input" placeholder="+91 0000000000">
                                </div>
                                <div class="col-12">
                                    <label class="fl-label">Email Address *</label>
                                    <input type="email" name="email" class="fl-input" placeholder="example@mail.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="fl-label">How can we help? *</label>
                                    <textarea name="message" class="fl-input fl-textarea" rows="5" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-red w-100 py-3" style="height: 56px; border-radius: 14px; font-size: 1.1rem;">
                                        Send Message <i class="fa fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer/>
    @include('scripts')
</body>
</html>