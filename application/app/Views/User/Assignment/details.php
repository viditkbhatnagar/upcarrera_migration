<style>
        .mymcard {
            border-radius: 10px;
            padding: 20px;
        }
        .instruction-box {
            background: #f4f0ff;
            padding: 15px;
            border-radius: 8px;
        }
        .upload-box {
            border: 2px dashed #ff7b54;
            padding: 20px;
            /*text-align: center;*/
            cursor: pointer;
            position: relative;
        }
        .upload-box input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .submit-btn {
            background-color: #ff7b54;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
    <div class="container mt-5">
        <div class="card mymcard shadow">
            <div class="card-body">
                <h4 class="fw-bold">Essay on Environmental Science.</h4>
                <p>Complete your assignments to master essential teaching skills and excel in your training journey...</p>
                
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-alt me-2"></i> <span>17/5/2024</span>
                    <i class="fas fa-clock ms-4 me-2"></i> <span>9:00 AM - 12:30 PM</span>
                </div>

                <div class="instruction-box mt-4">
                    <h5 class="fw-bold">Instruction</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-star text-warning"></i> Read the Assignment Prompt Carefully</li>
                        <li><i class="fas fa-star text-warning"></i> Submit as a PDF or Word file</li>
                        <li><i class="fas fa-star text-warning"></i> Focus on Key Topics</li>
                    </ul>
                </div>

                <form class="mt-4">
                    <label class="fw-bold">Document File</label>
                    <div class="mb-3">
                        <button class="btn btn-light w-100">
                            <i class="fas fa-download"></i> Download Assignment Files
                        </button>
                    </div>

                    <label class="fw-bold">Upload your Assignment</label>
                    <div class="upload-box mb-3" id="uploadBox">
                        <i class="fas fa-upload"></i>
                        <p>Upload File</p>
                        <small class="text-muted">Minimum Size 5 MB</small>
                        <input type="file" id="fileInput">
                    </div>

                    <button type="submit" class="submit-btn w-100">SUBMIT</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('uploadBox').addEventListener('click', function() {
            document.getElementById('fileInput').click();
        });
    </script>