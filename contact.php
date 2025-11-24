
<?php
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Contact Us | Mathrushree Fertility Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* Soft pink background similar to your original style */
            background: #ffe6f1; 
        }

        /* Replicating and enhancing the custom component styles */
        .contact-container-custom {
            /* Tailwind classes manage width, margin, padding, background, and rounded corners */
            transition: all 0.35s ease-in-out;
            box-shadow: 0 0 25px rgba(255, 80, 145, 0.38); /* Custom shadow for pink glow */
        }

        .contact-container-custom:hover {
            transform: scale(1.01);
            box-shadow: 0 0 38px rgba(255, 60, 130, 0.55);
        }

        /* Style the input fields and textarea */
        .form-control-custom {
            border: 2px solid #ffa7d3;
            border-radius: 9px;
            height: 48px; /* Slightly taller for better touch target */
            padding-left: 1rem;
            font-size: 1rem;
            transition: all 0.2s;
        }

        textarea.form-control-custom {
            min-height: 120px; /* Taller textarea */
            padding-top: 0.625rem;
        }

        .form-control-custom:focus {
            border-color: #e60077;
            box-shadow: 0 0 6px rgba(230, 0, 119, 0.4);
            outline: none; /* Remove default focus outline */
        }

        .btn-submit-custom {
            background: #e60077;
            transition: all 0.35s ease-in-out;
        }

        .btn-submit-custom:hover {
            background: #bf0062;
            box-shadow: 0 0 12px rgba(255, 60, 130, 0.6);
            transform: translateY(-2px);
        }

        /* Style for the Contact Info box */
        .contact-info-custom {
            background: #fff4fa;
            box-shadow: 0 0 18px rgba(255, 120, 170, 0.25);
        }
    </style>
</head>
<body class="min-h-screen">

<!-- The Contact Form Container -->
<div class="contact-container-custom max-w-4xl mx-auto my-12 md:my-24 bg-white p-8 md:p-12 rounded-3xl shadow-xl">
    
    <h2 class="text-center text-4xl font-extrabold text-[#e60077] mb-10 border-b-2 border-pink-100 pb-4">
        Connect With Our Care Team 📞
    </h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        
        <!-- Contact Form (Taking up a full column) -->
        <form method="POST" action="" class="space-y-4">
            <h3 class="text-2xl font-bold text-[#b3005a] mb-6">Send Us a Message</h3>
            
            <!-- Input 1: Name -->
            <div class="flex flex-col">
                <label for="name" class="font-semibold text-sm text-[#b3005a] mb-1">Your Name</label>
                <input type="text" id="name" name="name" class="form-control-custom w-full" placeholder="Full Name" required>
            </div>

            <!-- Input 2: Email -->
            <div class="flex flex-col">
                <label for="email" class="font-semibold text-sm text-[#b3005a] mb-1">Email Address</label>
                <input type="email" id="email" name="email" class="form-control-custom w-full" placeholder="Enter Your Email" required>
            </div>

            <!-- Input 3: Phone -->
            <div class="flex flex-col">
                <label for="phone" class="font-semibold text-sm text-[#b3005a] mb-1">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control-custom w-full" placeholder="Enter Your Phone" required>
            </div>

            <!-- Input 4: Message -->
            <div class="flex flex-col">
                <label for="message" class="font-semibold text-sm text-[#b3005a] mb-1">Your Message</label>
                <textarea id="message" name="message" class="form-control-custom w-full" placeholder="Write your message..."></textarea>
            </div>

            <button type="submit" class="btn-submit-custom w-full text-white py-3 rounded-xl font-bold text-lg shadow-lg">
                Send Message
            </button>
        </form>

        <!-- Contact Information (The vertical element) -->
        <div class="flex flex-col space-y-8">
            <!-- 1. Address Card -->
            <div class="contact-info-custom p-6 rounded-2xl flex items-start space-x-4">
                <div class="text-3xl text-[#e60077]">📍</div>
                <div>
                    <h3 class="text-xl font-bold text-[#e60077] mb-1">Our Location</h3>
                    <p class="text-gray-700">D.No.9-1-193/194, Pulipati Prasad Complex, Near Overbridge, Mamillagudem Rd, Khammam, Telangana 507001</p>
                </div>
            </div>

            <!-- 2. Phone Card -->
            <div class="contact-info-custom p-6 rounded-2xl flex items-start space-x-4">
                <div class="text-3xl text-[#e60077]">📱</div>
                <div>
                    <h3 class="text-xl font-bold text-[#e60077] mb-1">Call Us</h3>
                    <p class="text-gray-700 font-semibold">+91 8886668826</p>
                    <p class="text-gray-700 font-semibold">+91 8886668836</p>
                </div>
            </div>

            <!-- 3. Email Card -->
            <div class="contact-info-custom p-6 rounded-2xl flex items-start space-x-4">
                <div class="text-3xl text-[#e60077]">✉️</div>
                <div>
                    <h3 class="text-xl font-bold text-[#e60077] mb-1">Email Support</h3>
                    <p class="text-gray-700">info@mathrushreefertility.com</p>
                </div>
            </div>
            
            <!-- 4. Map Embed (Vertical space filler) -->
            <div class="w-full h-64 rounded-2xl overflow-hidden shadow-xl border-4 border-white">
                <iframe src="https://www.google.com/maps?q=Mathrushree+Fertility+Center+Khammam&output=embed"
                    width="100%" height="100%" style="border:0;" loading="lazy" allowfullscreen="" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </div>
</div>

</body>
</html>