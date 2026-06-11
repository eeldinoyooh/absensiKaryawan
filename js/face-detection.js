// Tunggu sampai DOM selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Tampilkan loading
    document.getElementById('loading').style.display = 'block';
    
    // Load model face-api.js
    Promise.all([
        faceapi.nets.tinyFaceDetector.loadFromUri('../models'),
        faceapi.nets.faceLandmark68Net.loadFromUri('../models'),
        faceapi.nets.faceRecognitionNet.loadFromUri('../models'),
    ]).then(() => {
        // Sembunyikan loading
        document.getElementById('loading').style.display = 'none';
        
        // Enable tombol absen
        const buttons = document.querySelectorAll('button[onclick^="capturePhoto"]');
        buttons.forEach(button => button.disabled = false);
        
        // Mulai webcam
        startWebcam();
    }).catch(err => {
        console.error('Error loading models:', err);
        alert('Gagal memuat model deteksi wajah. Silakan refresh halaman.');
    });
});

function startWebcam() {
    const video = document.getElementById('webcam');
    navigator.mediaDevices.getUserMedia({
        video: true,
        audio: false
    }).then(stream => {
        video.srcObject = stream;
    }).catch(err => {
        console.error("Error accessing webcam:", err);
        alert("Tidak dapat mengakses kamera. Pastikan kamera tersedia dan izin diberikan.");
    });
}

// Capture foto dan deteksi wajah
async function capturePhoto(type) {
    try {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');
        
        // Pastikan video sudah dimuat
        if (video.readyState !== video.HAVE_ENOUGH_DATA) {
            alert('Tunggu kamera siap...');
            return;
        }
        
        // Gambar frame dari webcam ke canvas
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Deteksi wajah
        const detection = await faceapi.detectSingleFace(canvas, new faceapi.TinyFaceDetectorOptions());
        
        if (detection) {
            // Jika wajah terdeteksi, simpan foto
            const photo = canvas.toDataURL('image/jpeg');
            document.getElementById('photoData').value = photo;
            
            // Submit form berdasarkan tipe absen
            if (type === 'masuk') {
                document.getElementById('formAbsenMasuk').submit();
            } else {
                document.getElementById('formAbsenKeluar').submit();
            }
        } else {
            alert('Wajah tidak terdeteksi. Pastikan wajah terlihat jelas di kamera.');
        }
    } catch (err) {
        console.error('Error capturing photo:', err);
        alert('Terjadi kesalahan saat mengambil foto. Silakan coba lagi.');
    }
} 