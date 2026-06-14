
<style>
 /* Base Styles */
.custom-card {
    border-radius: 0.5rem;
    background-color: #fff;
     /*box-shadow: 0px 5px 17px rgba(0, 0, 0, 0.1);*/
}

.custom-card-body {
    display: flex;
    align-items: center;
    padding: 1rem;
}

.custom-icon-container {
    width: 25%;
}

.custom-icon {
    width: 100%;
    min-width: 10px;
}

.custom-content-container {
    width: 75%;
    padding-left: 0.75rem;
}

.custom-title {
    font-weight: bold;
    font-size: 0.8rem;
    margin-bottom: 0;
}

.custom-subtitle {
    color: #6c757d;
    font-size: 0.7rem;
}

.custom-progress-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.custom-progress-bar-container {
    width: 75%;
    height: 0.5rem;
    background-color: #e9ecef;
    border-radius: 0.25rem;
    overflow: hidden;
}

.custom-progress-bar {
    height: 100%;
    background-color: #5290DB;
    border-radius: 0.25rem;
}

.custom-progress-percentage {
    font-weight: bold;
    font-size: 0.55rem;
}

/* Responsive Styles (Optional, if you want to adjust font sizes for smaller screens) */
@media (max-width: 768px) {
    .custom-title {
        font-size: 0.9rem;
    }

    .custom-subtitle {
        font-size: 0.6rem;
    }

    .custom-progress-percentage {
        font-size: 0.5rem;
    }
}

@media (max-width: 480px) {
    .custom-title {
        font-size: 0.7rem;
        margin-bottom: -8px;
    }

    .custom-subtitle {
        font-size: 0.5rem;
    }

    .custom-progress-percentage {
        font-size: 0.45rem;
    }
    
    .custom-card-body {
    padding: 0.5rem;
}

}
</style>
<div class="container-fluid">
  <div class="row">
      <div class="col-12 col-lg-8">
          <div class="row">
              <div class="col-12">
                  <img src="<?= base_url() ?>assets/user/images/ttiibannerimage.png" class="w-100">
              </div>
              <div class="col-6 col-md-4 pt-3">
                  <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard1icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Courses</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard1.png" class="w-100">-->
              </div>
              <div class="col-6 col-md-4 pt-3">
                <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard2icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Assignments</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%; background-color: #fb803d;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard2.png" class="w-100">-->
              </div>
              <div class="col-6 col-md-4 pt-3">
                  <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard3icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Badge Earned</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%; background-color: #F9D0B4;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard3.png" class="w-100">-->
              </div>
              <div class="col-6 col-md-4 pt-3">
                <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard4icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Practice</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%; background-color: #E95454;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard4.png" class="w-100">-->
              </div>
              <div class="col-6 col-md-4 pt-3">
                <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard5icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Payment</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%; background-color: #26A6FE;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard5.png" class="w-100">-->
              </div>
              <div class="col-6 col-md-4 pt-3">
                  <div class="custom-card custom-rounded shadow shadow-1">
                    <div class="custom-card-body custom-flex">
                        <div class="custom-icon-container">
                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicard6icon.png" alt="Icon" class="custom-icon">
                        </div>
                        <div class="custom-content-container">
                            <p class="custom-title">27/35</p>
                            <span class="custom-subtitle">Exam</span>
                            <div class="custom-progress-container">
                                <div class="custom-progress-bar-container">
                                    <div class="custom-progress-bar" style="width: 15%; background-color: #F2C34E;"></div>
                                </div>
                                <span class="custom-progress-percentage">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiicard6.png" class="w-100">-->
              </div>
              
              <div class="col-12 col-md-8 pt-3">
                    <h3 class="h4 text-dark mb-3">Hours Spent</h3>
                    <div class="card">
                        <div class="card-body">
                            <style>
                                .chart-container {
                                    display: flex;
                                    align-items: flex-end;
                                    height: 300px;
                                    width: 80%;
                                    margin: 20px auto;
                                    border-left: 2px solid #000;
                                    border-bottom: 2px solid #000;
                                    position: relative;
                                }
                                .bar {
                                    width: 25%;
                                    /*background-color: #F6935D;*/
                                    background: #205CB133;

                                    border-top-right-radius: 45px;
                                    border-top-left-radius: 45px;
                                    /*margin: 0 10px;*/
                                    position: relative;
                                    text-align: center;
                                    color: white;
                                    font-weight: bold;
                                }
                                .bar-label {
                                    position: absolute;
                                    bottom: -20px;
                                    width: 100%;
                                    text-align: center;
                                    color: #000;
                                }
                                .y-axis {
                                    position: absolute;
                                    left: -40px;
                                    top: 0;
                                    bottom: 0;
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: space-between;
                                }
                                .y-axis span {
                                    transform: rotate(-90deg);
                                    white-space: nowrap;
                                }
                            </style>
                            <div class="px-3 py-2 rounded-pill text-white" style="background-color: #FB803D; position: absolute; right: 20px;">
                                Weekly
                            </div>
                            <div class="chart-container">
                                <div class="y-axis">
                                    <span>22 Hr</span>
                                    <span>20 Hr</span>
                                    <span>15 Hr</span>
                                    <span>08 Hr</span>
                                    <span>0 Hr</span>
                                </div>
                                <div class="bar mx-2 mx-lg-3" style="height: 100%;" data-value="22"><div class="bar-label">Mon</div></div>
                                <div class="bar mx-2 mx-lg-3" style="height: 90.9%;" data-value="20"><div class="bar-label">Tue</div></div>
                                <div class="bar mx-2 mx-lg-3" style="height: 68.2%;" data-value="15"><div class="bar-label">Wed</div></div>
                                <div class="bar mx-2 mx-lg-3" style="height: 36.4%;" data-value="8"><div class="bar-label">Thu</div></div>
                                <div class="bar mx-2 mx-lg-3" style="height: 0%;" data-value="0"><div class="bar-label">Fri</div></div>
                            </div>
                        
                            <script>
                                // Function to update the chart dynamically
                                function updateChart(data) {
                                    const bars = document.querySelectorAll('.bar');
                                    bars.forEach((bar, index) => {
                                        const value = data[index];
                                        const heightPercentage = (value / 22) * 100; // 22 is the max value
                                        bar.style.height = `${heightPercentage}%`;
                                        bar.setAttribute('data-value', value);
                                    });
                                }
                        
                                // Example dynamic data
                                const newData = [18, 22, 10, 5, 2];
                                setTimeout(() => {
                                    updateChart(newData);
                                }, 2000); // Update the chart after 2 seconds
                            </script>
                        </div>
                    </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiigraph.png" class="w-100">-->
              </div>
              <div class="col-12 col-md-4 pt-3">
                   <style>
                        .mynewcard {
                            background: linear-gradient(135deg, #0a58ca, #0047ab);
                            color: white;
                            border-radius: 15px;
                            padding: 20px;
                            text-align: center;
                            /*width: 260px;*/
                        }
                
                        .progress-container {
                            position: relative;
                            width: 130px;
                            height: 90px; /* Increased height */
                            margin: 0 auto;
                        }
                
                        .progress-text {
                            position: absolute;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            font-size: 22px;
                            font-weight: bold;
                        }
                
                        .info-box {
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 10px;
                            padding: 10px;
                            margin-top: 15px;
                        }
                
                        /* Dynamic Progress */
                        .progress-circle {
                            transition: stroke-dashoffset 0.6s ease;
                        }
                    </style>
                    <h3 class="h4 text-dark mb-3">Attendance Statistics</h3>
                   <div class="card shadow-lg mynewcard">
                        <div class="progress-container">
                            <svg width="130" height="70" viewBox="0 0 130 70">
                                <defs>
                                    <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="white"/>
                                        <stop offset="100%" stop-color="lightblue"/>
                                    </linearGradient>
                                </defs>
                                <!-- Background Arc -->
                                <path d="M15,60 A50,50 0 1,1 115,60" stroke="#ffffff40" stroke-width="12" fill="transparent"/>
                                <!-- Progress Arc -->
                                <path class="progress-circle" d="M15,60 A50,50 0 1,1 115,60"
                                      stroke="url(#progressGradient)"
                                      stroke-width="12"
                                      fill="transparent"
                                      stroke-dasharray="157"
                                      stroke-dashoffset="157"/>
                            </svg>
                            <div class="progress-text">92%</div>
                        </div>
                        <h5 class="mt-3 text-white fs-4">Great Work!</h5>
                        <div class="info-box">
                            <p class="fs-3">You Have Attended 92% Of Your Classes So Far.</p>
                        </div>
                    </div>
                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            let percentage = 92; // Dynamic Progress
                            let totalLength = 157; // Full circle length
                            let progressArc = document.querySelector(".progress-circle");
                            progressArc.style.strokeDashoffset = totalLength * ((100 - percentage) / 100);
                        });
                    </script>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiigraph2.png" class="w-100">-->
              </div>
              <div  class="col-12 pt-3 ps-3">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
                    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                    <style>
                
                        .carousel-container {
                            position: relative;
                            max-width: 900px;
                            margin: auto;
                        }
                
                        .myswiper {
                            padding: 20px 0;
                        }
                
                        .myswiper-slide {
                            background: #fff;
                            border-radius: 15px;
                            padding: 20px;
                            /*box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);*/
                            text-align: left;
                            width: 280px;
                        }
                
                        .course-header {
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            font-size: 14px;
                            color: #555;
                        }
                
                        .course-header .badge {
                            background: #ff6b35;
                            color: white;
                            border-radius: 25px;
                            padding: 15px 10px;
                            font-size: 12px;
                        }
                
                        .course-title {
                            font-size: 18px;
                            font-weight: bold;
                            margin: 10px 0;
                            color: #222;
                        }
                
                        .myprogress-container {
                            display: flex;
                            align-items: center;
                            margin-top: 10px;
                        }
                
                        .myprogress-bar {
                            width: 100px;
                            height: 8px;
                            background: #e0e0e0;
                            border-radius: 5px;
                            position: relative;
                            margin-left: 10px;
                        }
                
                        .myprogress-fill {
                            height: 8px;
                            background: #ff6b35;
                            border-radius: 5px;
                            width: 64%;
                        }
                 
                    </style>
                    <div class="carousel-container">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="text-dark">Enrolled Courses</h2>
                            <div>
                                <!-- Navigation Buttons -->
                                <!--<div class="swiper-button-prev"></div>-->
                                <!--<div class="swiper-button-next"></div>-->
                            </div>
                        </div>
                        <div class="swiper myswiper">
                            <div class="swiper-wrapper">
                                <!-- Course Card -->
                                <div class="swiper-slide myswiper-slide shadow shadow-1">
                                    <div class="course-header py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                                        <span class="text-dark fs-4">Certification In</span>
                                        <div>
                                            <span class="badge">14 hrs</span>
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiiconarrow.png" alt="Icon" class="custom-icon" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                    <div class="course-title">AI Integration For 21st Century Classrooms</div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center justify-content-around">
                                                <strong class="fs-1">64%</strong>
                                                <span class="text-muted">Total <br>Course</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="myprogress-container">
                                                <div class="myprogress-bar me-2">
                                                    <div class="myprogress-fill"></div>
                                                </div>
                                                <span class="fw-bold">64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide myswiper-slide shadow shadow-1">
                                    <div class="course-header py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                                        <span class="text-dark fs-4">Certification In</span>
                                        <div>
                                            <span class="badge">14 hrs</span>
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiiconarrow.png" alt="Icon" class="custom-icon" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                    <div class="course-title">AI Integration For 21st Century Classrooms</div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center justify-content-around">
                                                <strong class="fs-1">64%</strong>
                                                <span class="text-muted">Total <br>Course</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="myprogress-container">
                                                <div class="myprogress-bar me-2">
                                                    <div class="myprogress-fill"></div>
                                                </div>
                                                <span class="fw-bold">64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide myswiper-slide shadow shadow-1">
                                    <div class="course-header py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                                        <span class="text-dark fs-4">Certification In</span>
                                        <div>
                                            <span class="badge">14 hrs</span>
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiiconarrow.png" alt="Icon" class="custom-icon" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                    <div class="course-title">AI Integration For 21st Century Classrooms</div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center justify-content-around">
                                                <strong class="fs-1">64%</strong>
                                                <span class="text-muted">Total <br>Course</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="myprogress-container">
                                                <div class="myprogress-bar me-2">
                                                    <div class="myprogress-fill"></div>
                                                </div>
                                                <span class="fw-bold">64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide myswiper-slide shadow shadow-1">
                                    <div class="course-header py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                                        <span class="text-dark fs-4">Certification In</span>
                                        <div>
                                            <span class="badge">14 hrs</span>
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiiconarrow.png" alt="Icon" class="custom-icon" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                    <div class="course-title">AI Integration For 21st Century Classrooms</div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center justify-content-around">
                                                <strong class="fs-1">64%</strong>
                                                <span class="text-muted">Total <br>Course</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="myprogress-container">
                                                <div class="myprogress-bar me-2">
                                                    <div class="myprogress-fill"></div>
                                                </div>
                                                <span class="fw-bold">64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide myswiper-slide shadow shadow-1">
                                    <div class="course-header py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                                        <span class="text-dark fs-4">Certification In</span>
                                        <div>
                                            <span class="badge">14 hrs</span>
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiiconarrow.png" alt="Icon" class="custom-icon" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                    <div class="course-title">AI Integration For 21st Century Classrooms</div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center justify-content-around">
                                                <strong class="fs-1">64%</strong>
                                                <span class="text-muted">Total <br>Course</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="myprogress-container">
                                                <div class="myprogress-bar me-2">
                                                    <div class="myprogress-fill"></div>
                                                </div>
                                                <span class="fw-bold">64%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                        var swiper = new Swiper('.swiper', {
                            slidesPerView: 1,
                            spaceBetween: 20,
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            },
                            breakpoints: {
                                768: { slidesPerView: 2 },
                                480: { slidesPerView: 1 }
                            }
                        });
                    </script>
              </div>
              <!--<div class="col-12 pt-3 ps-3  ">-->
                  
                  
              <!--  <span class="fw-bold fs-3">Enrolled Courses</span>-->
              <!--  <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/nextpreviousbutton.png" style="width: 90px;">-->
              <!--</div>-->
              <!--<div class="col-12 col-md-6 pt-3">-->
              <!--    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/enrolledcoursescard1.png" class="w-100">-->
              <!--</div>-->
              <!--<div class="col-12 col-md-6 pt-3">-->
              <!--    <img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/enrolledcoursescard1.png" class="w-100">-->
              <!--</div>-->
              <div class="col-12">
                  <style>
                      .specialized-slider {
                        overflow: hidden; /* Prevents overflowing */
                        width: 100%; /* Ensures it fits the parent container */
                    }
                    
                    .swiper-wrapper {
                        display: flex; /* Ensures slides are in a row */
                    }
                    
                    .swiper-slide {
                        flex-shrink: 0; /* Prevents slides from squishing */
                        width: auto; /* Ensures slides don’t exceed the container */
                    }

                  </style>
                  <h2 class="text-dark mb-3">Badges Earned</h2>
                      <div class="carousel-container specialized-slider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card shadow border-0 rounded-4  " style="background-color: #1A5FC3;">
                                    <div class="card-body">
                                        <div class="text-center">
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiimedalicon.png" alt="Icon" class="custom-icon mx-auto w-50" >
                                        </div>
                                        <div class="text-center">
                                            <span class="fs-1 text-white">17</span>
                                        </div>
                                        <div class="text-center">
                                            <span class="fs-6 text-white">Overall Badges</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow border-0 rounded-4">
                                    <div class="card-body">
                                        <div class="text-center">
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiimedalicon.png" alt="Icon" class="custom-icon mx-auto w-50" >
                                        </div>
                                        <div class="text-center my-1">
                                            <div class="fs-4 py-1  rounded-4 border border-2 text-muted">Platinum</div>
                                        </div>
                                        <div class="text-center">
                                            <span class="fs-6 text-muted">Earned</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow border-0 rounded-4">
                                    <div class="card-body">
                                        <div class="text-center">
                                            <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiimedalicon.png" alt="Icon" class="custom-icon mx-auto w-50" >
                                        </div>
                                        <div class="text-center my-1">
                                            <div class="fs-4 py-1  rounded-4 border border-2 text-warning">Gold</div>
                                        </div>
                                        <div class="text-center">
                                            <span class="fs-6 text-muted">Earned</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--<div class="swiper-pagination"></div>-->
                    </div>
                  <script>
                       // Swiper for Specialized Practices
                    new Swiper('.specialized-slider', {
                        slidesPerView: 1,
                        spaceBetween: 10,
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        breakpoints: {
                            640: { slidesPerView: 2, spaceBetween: 20 },
                            768: { slidesPerView: 3, spaceBetween: 30 },
                            1024: { slidesPerView: 4, spaceBetween: 40 },
                        },
                    });
                  </script>
                <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiibadge.png" class="w-100">-->
              </div>
               
              <div class="col-12 col-md-6 pt-3">
                  <h3 class="h3 text-dark">Recommended Courses</h3>
                  <div class="  rounded-4 px-3"  style="background-color: #1A5FC3;"><div class="course-header  py-3 border border-start-0 border-end-0 border-top-0 border-bottom-1 ">
                        <span class="text-white fs-4">Teachers Training</span>
                        <div>
                            <span class="badge px-3" style="background-color: #5290DB;">14 hrs</span>
                        </div>
                    </div> 
                    <div class="course-title text-white">Certification in Digital Classroom Management & LMS Tools</div>
                                    <button class="btn btn-light rounded-pill mb-4 mt-2 fw-bold" style="color: #5290DB;">START THE COURSE</button>
                    </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiirecommenedcourses.png" class="w-100">-->
              </div>
              <div class="col-12 col-md-6 pt-3">
                  <h3 class="h3 text-dark">Peer Performance</h3>
                  <div class="card rounded-4">
                      <div class="card-body p-0">
                          <div class="row">
                              <div class="col-6">
                                  <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiicardiconlast.png" alt="Icon" class="w-100" >
                              </div>
                              <div class="col-6">
                                    <div class="w-100 border border-1 border-muted py-3 text-center fw-bold">
                                        Progress Analysis
                                    </div>
                                    <div class="w-100 border border-1 border-muted p-2 d-flex align-items-center justify-content-between">
                                        <span class="fw-bold">Rank</span> <div class="py-2 px-3 rounded-3 bg-light">8</div>
                                    </div>
                                    <div class="w-100 border border-1 border-muted p-2 d-flex align-items-center justify-content-between">
                                        <span class="fw-bold">Stage</span> <div class="py-2 px-3 rounded-3 bg-light">8</div>
                                    </div>
                                    <div class="w-100 border border-1 border-muted p-2 d-flex align-items-center justify-content-between">
                                        <span class="fw-bold">Enrolled Students</span> <div class="py-2 px-3 rounded-3 bg-light">8</div>
                                    </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiipeerperformance.png" class="w-100">-->
              </div>
              
          </div>
      </div>
      <div class="col-12 col-lg-4">
          <div class="px-lg-4">
              <div class="d-flex align-items-center justify-content-between">
                  <span class="fw-bold fs-4">Profile</span>
                  <a href="<?= base_url('user/profile/index') ?>">
                    <img src="<?= base_url() ?>assets/user/images/ttiiicons/ttiiediticon.png" alt="Icon" style="width: 30px; height: 30px;" >
                  </a>
              </div>
              <div class="text-center">
                  <img src="<?=base_url()?>assets/user/images/users/avatar-1.jpg" class="rounded-circle mx-auto" style="width: 100px; height: 100px;">
                  <p class="fs-4 fw-bold mb-0">Admin</p>
                  <P class="text-muted">Enrollment No: 56897</P>
              </div>
              
              <div>
                 <style>
                    .mymycard {
                        max-width: 400px;
                        margin: 50px auto;
                        text-align: center;
                    }
                    .mymycard-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 10px;
                    }
                    .mymycard-header .arrow {
                        cursor: pointer;
                        font-size: 1.5rem;
                    }
                    .mymycard-body {
                        padding: 10px; 
                    }
                    .week-days {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 10px;
                    }
                    .week-days span {
                        flex: 1;
                        text-align: center;
                    }
                    .week-dates {
                        display: flex;
                        justify-content: space-between;
                    }
                    .week-dates span {
                        flex: 1;
                        text-align: center;
                        padding: 10px;
                        /*border: 1px solid #ddd;*/
                        margin: 2px;
                    }
                    .week-dates span.today {
                        background-color: #FC7024;
                        color: white;
                        border-radius: 50%;
                        width: 10px;
                    }
                </style>
                 <div class="card mymycard rounded-4">
                    <div class="card-header mymycard-header rounded-4">
                        <span class="arrow" id="prevWeek">&lt;</span>
                        <h5 id="monthYear">December 2025</h5>
                        <span class="arrow" id="nextWeek">&gt;</span>
                    </div>
                    <div class="card-body mymycard-body">
                        <div class="week-days">
                            <span>M</span>
                            <span>T</span>
                            <span>W</span>
                            <span>T</span>
                            <span>F</span>
                            <span>S</span>
                            <span>S</span>
                        </div>
                        <div class="week-dates" id="weekDates">
                            <!-- Dates will be populated here by JavaScript -->
                        </div>
                    </div>
                </div>
            
                <script>
                    let currentDate = new Date();
            
                    function updateCard() {
                        const monthYear = document.getElementById('monthYear');
                        const weekDates = document.getElementById('weekDates');
                        const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            
                        // Set the month and year
                        const month = currentDate.toLocaleString('default', { month: 'long' });
                        const year = currentDate.getFullYear();
                        monthYear.textContent = `${month} ${year}`;
            
                        // Calculate the start of the week (Monday)
                        const startOfWeek = new Date(currentDate);
                        startOfWeek.setDate(currentDate.getDate() - currentDate.getDay() + 1);
            
                        // Clear previous dates
                        weekDates.innerHTML = '';
            
                        // Get today's date for comparison
                        const today = new Date();
                        const todayDate = today.getDate();
                        const todayMonth = today.getMonth();
                        const todayYear = today.getFullYear();
            
                        // Populate the week dates
                        for (let i = 0; i < 7; i++) {
                            const date = new Date(startOfWeek);
                            date.setDate(startOfWeek.getDate() + i);
                            const dateElement = document.createElement('span');
                            dateElement.textContent = date.getDate();
            
                            // Check if this date is today
                            if (date.getDate() === todayDate && date.getMonth() === todayMonth && date.getFullYear() === todayYear) {
                                dateElement.classList.add('today');
                            }
            
                            weekDates.appendChild(dateElement);
                        }
                    }
            
                    document.getElementById('prevWeek').addEventListener('click', () => {
                        currentDate.setDate(currentDate.getDate() - 7);
                        updateCard();
                    });
            
                    document.getElementById('nextWeek').addEventListener('click', () => {
                        currentDate.setDate(currentDate.getDate() + 7);
                        updateCard();
                    });
            
                    // Initialize the card with the current week
                    updateCard();
                </script>
              </div>
              
                <div class="card rounded-4">
                    <div class="card-header rounded-top-4 d-flex align-items-center justify-content-between">
                        <span class="fw-bold fs-4">Courses Enrolled</span>
                        <a href="#" class="px-3 py-2 rounded-pill text-white" style="background-color: #FB803D;">Join</a>
                    </div>
                    <div class="card-body">
                        <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-3">
                            <input type="checkbox" id="courseCheckbox" checked class="custom-checkbox m-3 fs-4">
                            <label for="courseCheckbox" class="h5">Preprimary Teacher Training</label>
                        </div>
                        
                        <h6 class="h6 mt-3 ms-3">Addons</h6>
                        <div id="course_list">
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <label for="courseCheckbox" class="h5"> Teacher Training course</label>
                            </div>
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <label for="courseCheckbox" class="h5"> Teacher Training course</label>
                            </div>
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <label for="courseCheckbox" class="h5"> Teacher Training course</label>
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <style>
                    #course_list{
                        height: 150px;
                        padding: 10px;
                        width: 100%;
                        overflow-y: auto;
                    }
                    
                    #course_list::-webkit-scrollbar {
                      width: 10px;
                    }
                        
                    /* Track */
                    #course_list::-webkit-scrollbar-track {
                      background: #f1f1f1;
                    }
                        
                        /* Handle */
                    #course_list::-webkit-scrollbar-thumb {
                      background: #888;
                      border-radius: 10px;
                    }
                
                    /* Custom checkbox styling */
                    .custom-checkbox {
                        appearance: none; /* Remove default styling */
                        width: 24px; /* Set width */
                        height: 24px; /* Set height */
                        border: 2px solid #ccc; /* Add a border */
                        border-radius: 6px; /* Rounded corners */
                        cursor: pointer; /* Pointer cursor on hover */
                        position: relative;
                    }
                
                    /* Background color when checked */
                    .custom-checkbox:checked {
                        background-color: #FB803D;
                        border-color: #FB803D;
                    }
                
                    /* Custom checkmark */
                    .custom-checkbox:checked::after {
                        content: "✔"; /* Unicode checkmark */
                        font-size: 16px; /* Checkmark size */
                        color: white; /* Checkmark color */
                        position: absolute;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                    }
                </style>
                
                 <div class="card rounded-4">
                    <div class="card-header rounded-top-4 d-flex align-items-center justify-content-between">
                        <span class="fw-bold fs-5">Assignments(20)</span>
                        <span class="text-info">2/4 Complete</span>
                    </div>
                    <div class="card-body">
                        <div id="course_list">
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span>5 Dec 2024</span>
                                        <span>Mark: <span class="fw-bold">100</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span>5 Dec 2024</span>
                                        <span>Mark: <span class="fw-bold">100</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="border border-1 border-muted rounded-4 d-flex align-items-center p-1 mb-2">
                                <input type="checkbox" id="courseCheckbox"  class="custom-checkbox m-3 fs-4">
                                <div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span>5 Dec 2024</span>
                                        <span>Mark: <span class="fw-bold">100</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="card rounded-4">
                    <div class="card-header rounded-top-4 ">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">Exam</span>
                            <span class="text-light"> .</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="fs-1 fw-bold d-flex align-items-center">82%</div>
                                <div class="text-muted fs-6 d-flex align-items-center ps-2">Average Score</div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <style>
                            .mymymyprogress-container {
                            display: flex;
                            align-items: center;
                            margin-top: 10px;
                        }
                
                        .mymymyprogress-bar {
                            width: 100%;
                            height: 20px;
                            background: #F3F3F9;
                            border-radius: 45px;
                            position: relative;
                            margin-left: 10px;
                        }
                
                        .mymymyprogress-fill {
                            height: 20px;
                            background: #1A5FC3;
                            border-radius: 45px;
                            width: 30%;
                        }
                        </style>
                         <div class="d-flex align-items-center justify-content-between px-2"><span>Highest Score</span> <span>30%</span></div>
                         <div class="mymymyprogress-container">
                            <div class="mymymyprogress-bar me-2">
                                <div class="mymymyprogress-fill"></div>
                            </div>
                        </div>
                         <div class="d-flex align-items-center justify-content-between px-2 mt-3"><span>Lowest Score</span> <span>30%</span></div>
                         <div class="mymymyprogress-container">
                            <div class="mymymyprogress-bar me-2">
                                <div class="mymymyprogress-fill" style="background-color: #D0DAE9;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="card rounded-4">
                    <div class="card-header rounded-top-4 ">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">Upcoming Live Class</span>
                            <span class="text-success"><i class="ri-checkbox-circle-fill fs-3"></i></span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="fs-1 fw-bold d-flex align-items-center">15</div>
                                <div class="text-muted fs-6 d-flex align-items-center ps-2">Scheduled  Live Class</div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div id="course_list">
                            <div class=" rounded-4 d-flex align-items-center p-1 mb-2">
                                <span class="text-success"><i class="ri-checkbox-circle-fill fs-3"></i></span>
                                <div class="ps-2">
                                        <div><span>Jan 6-2025 | <span class="fw-bold">2 Hrs</span></span></div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                        
                                </div>
                            </div>
                            <div class=" rounded-4 d-flex align-items-center p-1 mb-2">
                                <span class="text-success"><i class="ri-checkbox-circle-fill fs-3"></i></span>
                                <div class="ps-2">
                                        <div><span>Jan 6-2025 | <span class="fw-bold">2 Hrs</span></span></div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                        
                                </div>
                            </div>
                            <div class=" rounded-4 d-flex align-items-center p-1 mb-2">
                                <span class="text-success"><i class="ri-checkbox-circle-fill fs-3"></i></span>
                                <div class="ps-2">
                                        <div><span>Jan 6-2025 | <span class="fw-bold">2 Hrs</span></span></div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                        
                                </div>
                            </div>
                            <div class=" rounded-4 d-flex align-items-center p-1 mb-2">
                                <span class="text-success"><i class="ri-checkbox-circle-fill fs-3"></i></span>
                                <div class="ps-2">
                                        <div><span>Jan 6-2025 | <span class="fw-bold">2 Hrs</span></span></div>
                                    <label for="courseCheckbox" class="h5 mb-1"> Teacher Training course</label>
                                        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
               
          </div>
                  <!--<img src="<?= base_url() ?>assets/user/images/lmsdashboardcards/ttiiprofilesection.png" class="w-100">-->
      </div>
  </div>

</div>