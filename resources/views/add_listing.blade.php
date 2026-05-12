<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')
    <title>Add Your Business | ThePrayagraj.in</title>
    
    <style>
        /* Custom Dropdown Styling */
        .custom-select-wrapper { position: relative; width: 100%; }
        .custom-select-box {
            width: 100%; height: 54px; padding: 0 18px;
            background: #f8fafc; border: 1.5px solid var(--border); border-radius: 12px;
            font-weight: 700; color: var(--ink); font-size: 0.95rem;
            display: flex; align-items: center; cursor: pointer; transition: all 0.3s ease;
        }
        .custom-select-box::after {
            content: "\f107"; font-family: "FontAwesome"; position: absolute; right: 18px; color: var(--muted);
        }
        .custom-select-box.active { border-color: var(--red); background: #fff; }
        .custom-select-options {
            position: absolute; top: 56px; left: 0; right: 0;
            background: #fff; border: 1.5px solid var(--border); border-radius: 12px;
            box-shadow: var(--shadow-lg); z-index: 1000; max-height: 250px; overflow-y: auto; display: none;
        }
        .custom-select-options.show { display: block; }
        .custom-option { padding: 12px 18px; font-size: 0.95rem; color: var(--ink2); cursor: pointer; }
        .custom-option:hover { background: var(--red-light); color: var(--red); }
        
        .step-progress-bar { background: var(--red) !important; height: 100%; width: 0%; transition: width 0.3s ease; }
        .step-indicator { 
            display: flex; justify-content: space-between; margin-bottom: 50px; 
            position: relative; padding: 0 10px;
        }
        .step-indicator::before {
            content: ''; position: absolute; top: 15px; left: 0; right: 0;
            height: 4px; background: var(--border); z-index: 1;
        }
        .step-indicator-progress {
            position: absolute; top: 15px; left: 0; height: 4px; 
            background: var(--red); z-index: 2; transition: width 0.3s ease;
        }
        .step-dot {
            width: 35px; height: 35px; background: #fff; border: 2px solid var(--border);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 800; z-index: 3; position: relative; transition: all 0.3s ease;
            color: var(--muted);
        }
        .step-dot.active { border-color: var(--red); color: var(--red); box-shadow: 0 0 0 5px rgba(232,35,42,0.1); }
        .step-dot.completed { background: var(--red); border-color: var(--red); color: #fff; }
        .step-label {
            position: absolute; top: 45px; left: 50%; transform: translateX(-50%);
            white-space: nowrap; font-size: 11px; font-weight: 800; text-transform: uppercase;
            color: var(--muted);
        }
        .step-dot.active .step-label { color: var(--red); }
        
        .step-content { display: none; animation: fadeIn 0.4s ease; }
        .step-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .custom-input:focus { border-color: var(--red); }
        .btn-next { background: var(--red); color: #fff; border-radius: 12px; font-weight: 800; padding: 12px 30px; border: none; }
        .btn-next:hover { background: var(--red-dark); }
        .btn-submit { background: var(--green); color: #fff; border-radius: 12px; font-weight: 800; padding: 12px 30px; border: none; }
    </style>
</head>

<body style="background-color: #f8fafc;">
    <x-header />

    <div class="internal-hero">
        <div class="container">
            <h1>Add Your Business</h1>
            <p>Reach thousands of customers in Prayagraj. Complete these 4 steps to get listed.</p>
        </div>
    </div>

    <section class="py-5" style="padding-bottom: 100px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white p-5 shadow-lg" style="border-radius: 24px; margin-top: -100px; border: 1.5px solid var(--border);">
                        
                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step-indicator-progress" id="progress-bar"></div>
                            <div class="step-dot active" data-step="1">1 <span class="step-label">Basics</span></div>
                            <div class="step-dot" data-step="2">2 <span class="step-label">Contact</span></div>
                            <div class="step-dot" data-step="3">3 <span class="step-label">Details</span></div>
                            <div class="step-dot" data-step="4">4 <span class="step-label">Media</span></div>
                        </div>

                        <form action="{{ url('add-listing') }}" method="POST" enctype="multipart/form-data" id="multiStepForm">
                            @csrf
                            
                            <!-- Step 1: Basics -->
                            <div class="step-content active" id="step-1">
                                <h3 class="section-title-alt mb-4">Business Basics</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Business Name *</label>
                                        <input type="text" name="business_name" class="fl-input" placeholder="e.g. Allahabad Packers" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Category *</label>
                                        <div class="custom-select-wrapper">
                                            <div class="custom-select-box" onclick="toggleDropdown('category-options')">Select Category</div>
                                            <input type="hidden" name="business_category_id" id="category-input" required>
                                            <div class="custom-select-options" id="category-options">
                                                @foreach($categories as $category)
                                                    <div class="custom-option" data-value="{{ $category->id }}" onclick="selectOption(this, 'category-input', 'category-options')">{{ $category->name }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Area (Location) *</label>
                                        <div class="custom-select-wrapper">
                                            <div class="custom-select-box" onclick="toggleDropdown('location-options')">Select Area</div>
                                            <input type="hidden" name="location_id" id="location-input" required>
                                            <div class="custom-select-options" id="location-options">
                                                @foreach($locations as $location)
                                                    <div class="custom-option" data-value="{{ $location->id }}" onclick="selectOption(this, 'location-input', 'location-options')">{{ $location->name }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Price Range</label>
                                        <div class="custom-select-wrapper">
                                            <div class="custom-select-box" onclick="toggleDropdown('price-options')">Optional</div>
                                            <input type="hidden" name="price_range" id="price-input">
                                            <div class="custom-select-options" id="price-options">
                                                <div class="custom-option" data-value="₹" onclick="selectOption(this, 'price-input', 'price-options')">₹ (Budget)</div>
                                                <div class="custom-option" data-value="₹₹" onclick="selectOption(this, 'price-input', 'price-options')">₹₹ (Mid-Range)</div>
                                                <div class="custom-option" data-value="₹₹₹" onclick="selectOption(this, 'price-input', 'price-options')">₹₹₹ (Premium)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 2: Contact -->
                            <div class="step-content" id="step-2">
                                <h3 class="section-title-alt mb-4">Contact Information</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Owner/Manager Name *</label>
                                        <input type="text" name="owner_name" class="fl-input" placeholder="Full Name" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Primary Phone *</label>
                                        <input type="text" name="phone" class="fl-input" placeholder="10 Digit Number" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">WhatsApp Number</label>
                                        <input type="text" name="whatsapp" class="fl-input" placeholder="Same as phone?">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="fl-label">Email Address</label>
                                        <input type="email" name="email" class="fl-input" placeholder="business@gmail.com">
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Details -->
                            <div class="step-content" id="step-3">
                                <h3 class="section-title-alt mb-4">Business Profile</h3>
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <label class="fl-label">Full Address *</label>
                                        <textarea name="address" class="fl-input fl-textarea" placeholder="Full Shop/Office address..." required></textarea>
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label class="fl-label">About Business</label>
                                        <textarea name="description" class="fl-input fl-textarea" placeholder="What services do you provide?"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 4: Media -->
                            <div class="step-content" id="step-4">
                                <h3 class="section-title-alt mb-4">Upload & Review</h3>
                                <div class="row">
                                    <div class="col-12 mb-4 text-center">
                                        <div style="border: 2px dashed var(--border); border-radius: 20px; padding: 40px; background: var(--surface); cursor: pointer;" onclick="document.getElementById('photo').click();">
                                            <input type="file" name="photo" id="photo" style="display: none;" onchange="previewImage(this);">
                                            <i class="fa fa-cloud-upload fa-3x mb-3 text-red"></i>
                                            <p id="file-name" style="font-weight: 700; color: var(--ink);">Click to upload business image</p>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="p-3 rounded-3 border bg-light d-flex gap-3 align-items-start">
                                            <input type="checkbox" style="width: 20px; height: 20px;" required>
                                            <label class="small m-0 text-muted">I confirm that all information provided is accurate and I am authorized to list this business in Prayagraj.</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="nav-buttons border-top mt-5 pt-4 d-flex justify-content-between">
                                <button type="button" class="btn-ghost" id="prevBtn" onclick="nextPrev(-1)" style="display: none;">Previous</button>
                                <button type="button" class="btn-red ms-auto" id="nextBtn" onclick="nextPrev(1)">Next Step</button>
                                <button type="submit" class="btn-red ms-auto" id="submitBtn" style="display: none; background: #16a34a;">Submit Listing</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
    @include('scripts')

    <script>
        let currentTab = 0;
        showTab(currentTab);

        function showTab(n) {
            let x = document.getElementsByClassName("step-content");
            for (let i = 0; i < x.length; i++) {
                x[i].classList.remove("active");
                x[i].style.display = "none";
            }
            x[n].classList.add("active");
            x[n].style.display = "block";
            
            if (n == 0) {
                document.getElementById("prevBtn").style.display = "none";
            } else {
                document.getElementById("prevBtn").style.display = "inline-block";
            }
            
            if (n == (x.length - 1)) {
                document.getElementById("nextBtn").style.display = "none";
                document.getElementById("submitBtn").style.display = "inline-block";
            } else {
                document.getElementById("nextBtn").style.display = "inline-block";
                document.getElementById("submitBtn").style.display = "none";
            }
            
            updateIndicator(n);
        }

        function nextPrev(n) {
            let x = document.getElementsByClassName("step-content");
            if (n == 1 && !validateForm()) return false;
            x[currentTab].style.display = "none";
            currentTab = currentTab + n;
            showTab(currentTab);
            window.scrollTo(0, 300);
        }

        function validateForm() {
            let x, y, i, valid = true;
            x = document.getElementsByClassName("step-content");
            y = x[currentTab].querySelectorAll("input[required], select[required], textarea[required]");

            for (i = 0; i < y.length; i++) {
                if (y[i].value == "") {
                    y[i].classList.add("is-invalid");
                    valid = false;
                } else {
                    y[i].classList.remove("is-invalid");
                }
            }
            return valid;
        }

        function updateIndicator(n) {
            let dots = document.getElementsByClassName("step-dot");
            let progressBar = document.getElementById("progress-bar");
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove("active", "completed");
                if (i < n) dots[i].classList.add("completed");
                if (i == n) dots[i].classList.add("active");
            }
            progressBar.style.width = (n / (dots.length - 1)) * 100 + "%";
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                document.getElementById('file-name').innerHTML = "Selected: " + input.files[0].name;
            }
        }

        function toggleDropdown(id) {
            const el = document.getElementById(id);
            const isShown = el.classList.contains('show');
            document.querySelectorAll('.custom-select-options').forEach(opt => opt.classList.remove('show'));
            if (!isShown) el.classList.add('show');
            event.stopPropagation();
        }

        function selectOption(el, inputId, optionsId) {
            const val = el.getAttribute('data-value');
            const text = el.innerText;
            document.getElementById(inputId).value = val;
            document.getElementById(optionsId).previousElementSibling.previousElementSibling.innerText = text;
            document.getElementById(optionsId).classList.remove('show');
            event.stopPropagation();
        }

        window.onclick = function() {
            document.querySelectorAll('.custom-select-options').forEach(opt => opt.classList.remove('show'));
        };
    </script>
</body>
</html>
