<?php

namespace App\Policies;

use App\Models\Module;
use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function viewAny(User $user, Module $quiz)
    {
        return $quiz->module->course->tutor_id === $user->id;
    }

    public function create(User $user, Quiz $quiz)
    {
        return $quiz->module->course->tutor_id === $user->id;
    }

    public function update(User $user, Quiz $quiz)
    {
        return $user->id === $quiz->module->course->tutor_id;
    }

    public function delete(User $user, Quiz $quiz)
    {
        return $user->id === $quiz->module->course->tutor_id;
    }

}
