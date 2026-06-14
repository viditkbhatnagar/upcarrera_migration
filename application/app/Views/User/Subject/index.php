<div class="row px-md-5">
    <div class="col-md-4">
        <h3 class="h2 mb-4"><?=$subject['title']?></h3>
        <div class="row mt-4">
        <div class="col">
          <a href="<?= base_url('app/live_class/index/'.$subject['id']) ?>">
            <div class="item-cards card rounded-4 shadow bg-success">
              <div
                class="card-body px-4 d-flex align-items-center justify-content-evenly"
              >
                <i class="text-white ri-live-fill fs-2"></i>
                <h3 class="h5 mb-0 text-white">Live Class</h3>
              </div>
            </div>
          </a>
        </div>
        <div class="col">
          <a href="<?= base_url('app/exams/index/' .$subject['id']) ?>">
            <div class="item-cards card rounded-4 shadow bg-info">
              <div
                class="card-body px-4 d-flex align-items-center justify-content-evenly"
              >
                <i class="text-white ri-file-list-fill fs-2"></i>
                <h3 class="h5 mb-0 text-white me-4">Exams</h3>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="row">
        <div class="col">
          <a href="<?= base_url('app/materials/subject_materials/'.$subject['id'])  ?>">
            <div class="item-cards card rounded-4 shadow bg-warning">
              <div
                class="card-body px-4 d-flex align-items-center justify-content-evenly"
              >
                <i class="text-white ri-book-3-fill fs-2"></i>
                <h3 class="h5 mb-0 text-white">Materials</h3>
              </div>
            </div>
          </a>
        </div>
        <div class="col">
          <a href="<?= $practice_link ?>">
            <div class="item-cards card rounded-4 shadow bg-primary">
              <div
                class="card-body px-4 d-flex align-items-center justify-content-evenly"
              >
                <i class="text-white ri-pencil-fill fs-2"></i>
                <h3 class="h5 mb-0 text-white">Practice</h3>
              </div>
            </div>
          </a>
        </div>
      </div>

    </div>
    <div class="col-md-8">
        <h3 class="h2 mb-3">Lessons</h3>
        <?php if (!empty($lesson_data)) { // Use $lesson_data as set in the controller ?>
            <?php foreach ($lesson_data as $lesson) { ?>
                <a href="<?= base_url('app/lessons/index/' . $lesson['id'])?>" class="card-link">
                    <div class="card rounded-4 shadow course-list-a">
                        <div class="card-body py-2 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <img src="https://icons.veryicon.com/png/o/education-technology/educational-institution-icon/teacher-7.png" class="avatar-sm"/>
                                <div class="ms-3">
                                    <h3 class="fw-bold h4 mb-0"><?= $lesson['title'] ?></h3>
                                    <span>Videos : <?=$lesson['lesson_count'] ?? 0?> </span>
                                </div>
                            </div>
                            <div>
                                <i class="ri-arrow-right-s-line" style="font-size: 2.5rem"></i>
                            </div>
                        </div>
                    </div>
                </a>
            <?php } ?>
        <?php } else { ?>
            <p>No Lessons available.</p>
        <?php } ?>
    </div>
</div>
