<style>
    .course-card {
        border-radius: 16px;
        /*box-shadow: 0 8px 24px rgba(255, 83, 83, 0.2);*/
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    /*.course-card:hover {*/
    /*    transform: translateY(-5px);*/
    /*}*/

    .course-card img {
        width: 100%;
        height: auto;
    }

    .progress-bar {
        background-color: #03306F;
    }

    .btn-custom {
        border: 1px solid #ff6b6b;
        color: #ff6b6b;
        border-radius: 8px;
        transition: background-color 0.3s;
    }

    .btn-custom:hover {
        background-color: #ff6b6b;
        color: #fff;
    }
    
    
</style>

<style>
        .live-card {
            border: none;
            border-radius: 16px;
            /*box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);*/
            padding: 20px;
            max-width: 350px;
            background: #fff;
        }

        .live-badge {
            background-color: #ff7f50;
            color: white;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 14px;
            font-weight: bold;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .info-box i {
            font-size: 18px;
            color: #6c757d;
        }
    </style>
    
        <style>
        .mycourse-course-card {
            border: none;
            border-radius: 12px;
            /*box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);*/
            padding: 15px;
            max-width: 350px;
            background: #fff;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .mycourse-course-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        .mycourse-progress-bar-container {
            width: 100%;
            background: #e9ecef;
            border-radius: 8px;
            overflow: hidden;
            height: 8px;
            margin-top: 8px;
        }
        .mycourse-progress-bar {
            width: 45%;
            height: 100%;
            background: navy;
        }
        .mycourse-progress-text {
            font-size: 14px;
            font-weight: bold;
            color: navy;
            text-align: right;
        }
    </style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-lg-8">
            
            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycoursebanner.png" class="w-100">
             
            <div class="row mt-4">
                <div class="col-6 col-md-3">
                    <div class="card rounded-4" style="background: linear-gradient(180deg, rgba(218, 233, 254, 0.5) 0%, #FFFFFF 41.9%);">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycourseongoingicon.png" class="w-100">
                                </div>
                                <div class="col-8 p-0 d-flex align-items-center">
                                    <span class="text-muted">Ongoing</span>
                                </div>
                                <div class="col-12 pt-4">
                                    <span class="fs-1">2</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card rounded-4" style="background: linear-gradient(180deg, rgb(89 255 125 / 10%) 0%, #FFFFFF 44.01%);">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycoursecompletedicon.png" class="w-100">
                                </div>
                                <div class="col-8 p-0 d-flex align-items-center">
                                    <span class="text-muted">Completed</span>
                                </div>
                                <div class="col-12 pt-4">
                                    <span class="fs-1">1</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card rounded-4" style="background: linear-gradient(180deg, rgba(255, 223, 214, 0.5) 0%, #FFFFFF 54.23%);">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycoursecertificateicon.png" class="w-100">
                                </div>
                                <div class="col-8 p-0 d-flex align-items-center">
                                    <span class="text-muted">Certificate</span>
                                </div>
                                <div class="col-12 pt-4">
                                    <span class="fs-1">2</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card rounded-4" style="background: linear-gradient(180deg, rgba(206, 194, 255, 0.2) 0%, #FFFFFF 43.66%);">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycoursehoursicon.png" class="w-100">
                                </div>
                                <div class="col-8 p-0 d-flex align-items-center">
                                    <span class="text-muted">Hours Spend</span>
                                </div>
                                <div class="col-12 pt-4">
                                    <span class="fs-1">728</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <h3 class="h3 text-dark mb-3">Active Course</h3>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                     <div class="card course-card">
                         <div class="px-3 pt-3">
                            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/153.png" alt="Nursery Class">
                         </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Nursery Teacher</h5>
                            <p class="text-muted">5 Subjects • 4 Hours</p>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="mt-2 fw-semibold">45%</p>
                            <a href="<?= base_url('user/lessons/index') ?>" class="btn btn-custom w-100">Continue Course</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                     <div class="card course-card">
                         <div class="px-3 pt-3">
                            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/153.png" alt="Nursery Class">
                         </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Nursery Teacher</h5>
                            <p class="text-muted">5 Subjects • 4 Hours</p>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="mt-2 fw-semibold">45%</p>
                            <a href="<?= base_url('user/lessons/index') ?>" class="btn btn-custom w-100">Continue Course</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                     <div class="card course-card">
                         <div class="px-3 pt-3">
                            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/153.png" alt="Nursery Class">
                         </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Nursery Teacher</h5>
                            <p class="text-muted">5 Subjects • 4 Hours</p>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="mt-2 fw-semibold">45%</p>
                            <a href="<?= base_url('user/lessons/index') ?>" class="btn btn-custom w-100">Continue Course</a>
                        </div>
                    </div>
                </div>
            </div>  
            <div class="row">
                <div class="col-12">
                    <h3 class="h3 text-dark mb-3">Other Course</h3>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                     <div class="card course-card">
                         <div class="px-3 pt-3">
                            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/153.png" alt="Nursery Class">
                         </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Nursery Teacher</h5>
                            <p class="text-muted">5 Subjects • 4 Hours</p>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="mt-2 fw-semibold">45%</p>
                            <a href="<?= base_url('user/lessons/index') ?>" class="btn btn-custom w-100">Continue Course</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                     <div class="card course-card">
                         <div class="px-3 pt-3">
                            <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/153.png" alt="Nursery Class">
                         </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Nursery Teacher</h5>
                            <p class="text-muted">5 Subjects • 4 Hours</p>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="mt-2 fw-semibold">45%</p>
                            <a href="<?= base_url('user/lessons/index') ?>" class="btn btn-custom w-100">Continue Course</a>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
        
        <div class="col-12 col-lg-4">
            <div class="live-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Live Now</h6>
                    <span class="live-badge">JOIN</span>
                </div>
                <h5 class="mt-2">Strategies for Job Seekers & Professionals</h5>
                <div class="mt-3 d-flex justify-content-between info-box">
                    <div class="d-flex align-items-center">
                        <i class="ri-time-line fs-2"></i>
                        <div class="ms-2">
                            <strong>45 Min</strong>
                            <p class="mb-0 text-muted" style="font-size: 12px;">Duration</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="ri-calendar-2-line fs-2"></i>
                        <div class="ms-2">
                            <strong>17 Jan 2025</strong>
                            <p class="mb-0 text-muted" style="font-size: 12px;">Date</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 class="my-3">Continue Learning</h3>
                <div class="mycourse-course-card mb-2">
                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycourselessonscardimg.png" alt="Course Image" class="mycourse-course-image">
                    <div class="w-100">
                        <h6 class="mb-1">The Art Of Motivation</h6>
                        <p class="text-muted mb-1" style="font-size: 14px;">Lesson 2 &bull; Video 5</p>
                        <div>
                            
                        </div>
                        <div class="mycourse-progress-bar-container">
                            <div class="mycourse-progress-bar"></div>
                        </div>
                        <div class="mycourse-progress-text">45%</div>
                    </div>
                </div>
                <div class="mycourse-course-card mb-2">
                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycourselessonscardimg.png" alt="Course Image" class="mycourse-course-image">
                    <div class="w-100">
                        <h6 class="mb-1">The Art Of Motivation</h6>
                        <p class="text-muted mb-1" style="font-size: 14px;">Lesson 2 &bull; Video 5</p>
                        <div>
                            
                        </div>
                        <div class="mycourse-progress-bar-container">
                            <div class="mycourse-progress-bar"></div>
                        </div>
                        <div class="mycourse-progress-text">45%</div>
                    </div>
                </div>
                <div class="mycourse-course-card mb-2">
                    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/mycourselessonscardimg.png" alt="Course Image" class="mycourse-course-image">
                    <div class="w-100">
                        <h6 class="mb-1">The Art Of Motivation</h6>
                        <p class="text-muted mb-1" style="font-size: 14px;">Lesson 2 &bull; Video 5</p>
                        <div>
                            
                        </div>
                        <div class="mycourse-progress-bar-container">
                            <div class="mycourse-progress-bar"></div>
                        </div>
                        <div class="mycourse-progress-text">45%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>