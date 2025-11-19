
// File Upload Functionality
function setupFileUpload(uploadAreaId, fileInputId, previewId, fileNameId, fileSizeId) {
    const uploadArea = document.getElementById(uploadAreaId);
    const fileInput = document.getElementById(fileInputId);
    const preview = document.getElementById(previewId);
    const fileName = document.getElementById(fileNameId);
    const fileSize = document.getElementById(fileSizeId);

    uploadArea.addEventListener('click', () => fileInput.click());

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFileSelect(fileInput, preview, fileName, fileSize);
        }
    });

    fileInput.addEventListener('change', () => {
        handleFileSelect(fileInput, preview, fileName, fileSize);
    });
}

function handleFileSelect(fileInput, preview, fileName, fileSize) {
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileSizeKB = Math.round(file.size / 1024);

        fileName.textContent = file.name;
        fileSize.textContent = fileSizeKB + ' KB';
        preview.style.display = 'block';

        // Update progress
        updateProgress();
    }
}

function removeFile(type) {
    const fileInput = document.getElementById(type + 'File');
    const preview = document.getElementById(type + 'Preview');

    fileInput.value = '';
    preview.style.display = 'none';

    // Update progress
    updateProgress();
}

// Progress Tracking
function updateProgress() {
    const form = document.getElementById('jobApplicationForm');
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    const fileInputs = form.querySelectorAll('input[type="file"][required]');
    let completed = 0;
    let total = inputs.length;

    // Check regular inputs
    inputs.forEach(input => {
        if (input.type !== 'file' && input.value.trim() !== '') {
            completed++;
        }
    });

    // Check file inputs
    fileInputs.forEach(input => {
        if (input.files.length > 0) {
            completed++;
        }
    });

    const progress = Math.round((completed / total) * 100);
    const progressBar = document.getElementById('applicationProgress');
    const progressText = document.getElementById('progressText');

    progressBar.style.width = progress + '%';
    progressText.textContent = progress + '%';
}

// Form Validation and Submission
document.getElementById('jobApplicationForm').addEventListener('submit', function (e) {
    e.preventDefault();

    // Validate form
    let isValid = true;
    const requiredFields = this.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        if (field.type === 'file') {
            if (field.files.length === 0) {
                document.getElementById(field.id + 'Error').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById(field.id + 'Error').style.display = 'none';
            }
        } else if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (isValid) {
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
        submitBtn.disabled = true;

        // Simulate API call
        setTimeout(() => {
            // Show success modal
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 2000);
    }
});

// Real-time validation and progress tracking
document.querySelectorAll('#jobApplicationForm input, #jobApplicationForm select, #jobApplicationForm textarea').forEach(element => {
    element.addEventListener('input', updateProgress);
    element.addEventListener('change', updateProgress);
});

// Initialize file uploads
document.addEventListener('DOMContentLoaded', function () {
    setupFileUpload('resumeUpload', 'resumeFile', 'resumePreview', 'resumeFileName', 'resumeFileSize');
    setupFileUpload('coverLetterUpload', 'coverLetterFile', 'coverLetterPreview', 'coverLetterFileName', 'coverLetterFileSize');

    // Initial progress update
    updateProgress();
});
