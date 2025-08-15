<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Now - Lawyer Hub</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #8B4513, #D2B48C);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background-color: #fff8f0;
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .form-label {
            color: #5b3a29;
            font-weight: bold;
        }

        .btn-gold {
            background-color: #a0522d;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-gold:hover {
            background-color: #cd853f;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center text-white mb-4">Book a Consultation</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <form method="POST" action="{{ route('book.now.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="lawyer" class="form-label">Select Lawyer</label>
                        <select class="form-select" id="lawyer" name="lawyer" required>
                            <option value="">-- Choose Lawyer --</option>
                            <option value="Mr. Zain Ahmed">Mr. Zain Ahmed</option>
                            <option value="Mr. Hassan Raza">Mr. Hassan Raza</option>
                            <option value="Mr. Ali Farooq">Mr. Ali Farooq</option>
                            <option value="Mr. Usman Tariq">Mr. Usman Tariq</option>
                            <option value="Mr. Farhan Qureshi">Mr. Farhan Qureshi</option>
                            <option value="Mr. Salman Malik">Mr. Salman Malik</option>
                            <option value="Mr. Danish Khan">Mr. Danish Khan</option>
                            <option value="Mr. Imran Shah">Mr. Imran Shah</option>
                            <option value="Mr. Taha Khalid">Mr. Taha Khalid</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Select Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">-- Law Category --</option>
                            <option value="Corporate Law Specialist">Corporate Law Specialist</option>
                            <option value="Criminal Defense Attorney">Criminal Defense Attorney</option>
                            <option value="Family & Civil Law Expert">Family & Civil Law Expert</option>
                            <option value="Immigration Lawyer">Immigration Lawyer</option>
                            <option value="Tax Consultant">Tax Consultant</option>
                            <option value="Intellectual Property">Intellectual Property</option>
                            <option value="Real Estate Law">Real Estate Law</option>
                            <option value="Environmental Law">Environmental Law</option>
                            <option value="Cyber Crime & IT Law">Cyber Crime & IT Law</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" name="name" id="name" required />
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" id="email" required />
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" name="phone" id="phone" required />
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Preferred Date</label>
                        <input type="date" class="form-control" name="date" id="date" required />
                    </div>

                    <div class="mb-3">
                        <label for="time" class="form-label">Preferred Time</label>
                        <input type="time" class="form-control" name="time" id="time" required />
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Additional Message</label>
                        <textarea class="form-control" name="message" id="message" rows="3"></textarea>
                    </div>

                    <div class="text-center">
                        <button class="btn btn-gold px-5 py-2" type="submit">Book Now</button>
                    </div>
                </form>

                @if(session('success'))
                <div class="alert alert-success mt-3 text-center">
                {{ session('success') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#a0522d',
    });
</script>
@endif


</body>
</html>
