@extends('layouts.pwa')

@section('title', 'Self Check-in | Elite Hotel')

@section('content')
<div class="glass-card">
    <h2 style="margin: 0 0 10px 0; font-size: 28px;">Welcome Home</h2>
    <p style="color: var(--text-dim); margin: 0 0 20px 0;">Booking #{{ $booking->booking_number }}</p>

    <div style="display: flex; gap: 15px; margin-bottom: 25px;">
        <div style="flex: 1; background: rgba(255,255,255,0.03); padding: 12px; border-radius: 12px;">
            <div style="font-size: 12px; color: var(--text-dim);">Check-in</div>
            <div style="font-weight: 500;">{{ $booking->check_in->format('D, d M') }}</div>
        </div>
        <div style="flex: 1; background: rgba(255,255,255,0.03); padding: 12px; border-radius: 12px;">
            <div style="font-size: 12px; color: var(--text-dim);">Room Type</div>
            <div style="font-weight: 500;">{{ $booking->variant->name }}</div>
        </div>
    </div>

    <form id="checkinForm" action="{{ route('guest.checkin.submit', $booking) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Document Type</label>
        <select name="document_type" style="width: 100%; background: #25282c; color: #fff; border: 1px solid rgba(255,255,255,0.1); padding: 12px; border-radius: 12px; margin-bottom: 20px;">
            <option value="passport">Passport</option>
            <option value="id_card">National ID</option>
            <option value="drivers_license">Driver's License</option>
        </select>

        <label for="documentUpload" class="upload-area">
            <div style="font-size: 40px; margin-bottom: 10px;">📄</div>
            <div style="font-weight: 500;">Upload Identification</div>
            <div style="font-size: 12px; color: var(--text-dim);">Take a photo or upload a file</div>
            <input type="file" id="documentUpload" name="document" accept="image/*" required>
        </label>
        
        <div id="filePreview" style="margin: 15px 0; display: none; text-align: center;">
            <img src="" id="previewImg" style="max-width: 100%; border-radius: 12px; border: 2px solid var(--primary);">
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 20px;">Confirm Check-in</button>
    </form>
</div>

<script>
    const fileInput = document.getElementById('documentUpload');
    const preview = document.getElementById('filePreview');
    const previewImg = document.getElementById('previewImg');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('checkinForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Processing...';

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const result = await response.json();
            
            if (result.success) {
                document.querySelector('.glass-card').innerHTML = `
                    <div style="text-align: center; padding: 40px 0;">
                        <div style="font-size: 60px; margin-bottom: 20px;">✨</div>
                        <h2 style="font-size: 24px;">All Set!</h2>
                        <p style="color: var(--text-dim);">${result.message}</p>
                        <a href="/" class="btn-primary" style="display: block; text-decoration: none; text-align: center; margin-top: 30px;">Go to Dashboard</a>
                    </div>
                `;
            } else {
                alert('Error: ' + (result.message || 'Something went wrong'));
                submitBtn.disabled = false;
                submitBtn.innerText = 'Confirm Check-in';
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred. Please try again.');
            submitBtn.disabled = false;
            submitBtn.innerText = 'Confirm Check-in';
        }
    });
</script>
@endsection
