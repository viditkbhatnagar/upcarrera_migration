<?php
namespace App\Controllers\App;

use App\Models\Student_fee_model;
use App\Models\Students_model;
use App\Models\Course_model;

use DateTime;

class Student_fee extends AppBaseController
{
    private $student_fee_model;
    private $students_model;
    private $course_model;

    public function __construct()
    {
        parent::__construct();
        $this->student_fee_model = new Student_fee_model();
        $this->students_model = new Students_model();
        $this->course_model = new Course_model();
    }

    public function add($id)
    {
        if ($this->request->getMethod() === 'post') {
            $amount = $this->request->getPost('amount');

            $course_id = $this->students_model->get_join(
                [
                    ['course', 'course.id = students.course_id'],
                ],
                ['student_id' => $id],
                ['course.id']
            )->getRowArray()['id'];

            $this->data['specialisations'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $course_id],
                ['specialisations.fee_structure', 'specialisations.total_amount']
            )->getResultArray();

            $total_course_amount = array_sum(array_column($this->data['specialisations'], 'total_amount'));

            $this->data['payments'] = $this->student_fee_model->get(['student_id' => $id])->getResultArray();
            $total_payment = 0;
            if (!empty($this->data['payments'])) {
                foreach ($this->data['payments'] as $payment) {
                    if ($payment['status'] === 'Paid') {
                        $total_payment += $payment['amount'];
                    }
                }
            }
            //   echo "tot course".$total_course_amount;
            //   echo "tot paid".$total_payment; exit;

            if (($total_payment + $amount) > $total_course_amount) {
                session()->setFlashdata('message_danger', "Amount exceeds the total course amount.");
            } else {
                $data = [
                    'installment_details' => $this->request->getPost('installment_details'),
                    'amount' => $amount,
                    'due_date' => $this->request->getPost('due_date'),
                    'paid_date' => $this->request->getPost('payment_date'),
                    'payment_mode' => $this->request->getPost('payment_mode'),
                    'payment_to' => $this->request->getPost('payment_to'),
                    'status' => $this->request->getPost('status'),
                    'student_id' => $id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => get_user_id(),
                ];

                $result = $this->student_fee_model->add($data);

                if ($result) {
                    session()->setFlashdata('message_success', "Payment added successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Please try again.");
                }
            }

            return redirect()->to(base_url('app/students/edit/' . $id . '?active=4'));
        } else {
            $this->data['id'] = $id;
            return view('App/Student_fee/add', $this->data);
        }
    }


    public function edit($id)
    {
        if ($this->request->getMethod() === 'post') {
            $student_id = $this->request->getPost('student_id');
            $amount = $this->request->getPost('amount');

            $course_id = $this->students_model->get_join(
                [
                    ['course', 'course.id = students.course_id'],
                ],
                ['student_id' => $student_id],
                ['course.id']
            )->getRowArray()['id'];


            $this->data['specialisations'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $course_id],
                ['specialisations.fee_structure', 'specialisations.total_amount']
            )->getResultArray();

            $total_course_amount = array_sum(array_column($this->data['specialisations'], 'total_amount'));

            $this->data['payments'] = $this->student_fee_model->get(['student_id' => $student_id, 'student_payment_id !=' => $id])->getResultArray();
            $total_payment = 0;
            if (!empty($this->data['payments'])) {
                foreach ($this->data['payments'] as $payment) {
                    if ($payment['status'] === 'Paid') {
                        $total_payment += $payment['amount'];
                    }
                }
            }

            if (($total_payment + $amount) > $total_course_amount) {
                session()->setFlashdata('message_danger', "Amount exceeds the total course amount.");
            } else {
                $student_data = [
                    'installment_details' => $this->request->getPost('installment_details'),
                    'amount' => $amount,
                    'due_date' => $this->request->getPost('due_date'),
                    'payment_mode' => $this->request->getPost('payment_mode'),
                    'paid_date' => $this->request->getPost('payment_date'),
                    'payment_to' => $this->request->getPost('payment_to'),
                    'status' => $this->request->getPost('status'),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $student_result = $this->student_fee_model->edit($student_data, ['student_payment_id' => $id]);

                if ($student_result) {
                    session()->setFlashdata('message_success', "Student Fee Updated Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong while updating student details! Try Again.");
                }
            }

            return redirect()->to(base_url('app/students/edit/' . $student_id . '?active=4'));
        } else {
            // Load the edit view with current data
            $this->data['edit_data'] = $this->student_fee_model->get(['student_payment_id' => $id])->getRowArray();
            return view('App/Student_fee/edit', $this->data);
        }
    }


    public function delete()
    {
        $id = $this->request->getVar('id');
        $student_id = $this->request->getVar('student_id');
        if ($id > 0) {
            if ($this->student_fee_model->remove(['student_payment_id' => $id])) {
                session()->setFlashdata('message_success', "Student Payment Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/students/edit/' . $student_id . '?active=4'));
    }


}
