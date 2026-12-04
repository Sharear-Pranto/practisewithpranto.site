<?php

// Every permission a moderator can be given. To add one later, add a line here, then use it in the
// routes (StaffAccess middleware) or in a view (@can). Admin always has every permission.
return [
    'list' => [
        'questions.manage' => ['label' => 'Add and edit questions', 'group' => 'Question bank'],
        'questions.delete' => ['label' => 'Delete questions', 'group' => 'Question bank'],
        'chapters.manage'  => ['label' => 'Add and edit chapters', 'group' => 'Question bank'],
        'chapters.delete'  => ['label' => 'Delete chapters', 'group' => 'Question bank'],
        'papers.generate'  => ['label' => 'Generate papers, view generated questions and answers (no PDF/DOCX download)', 'group' => 'Papers'],
        'papers.download'  => ['label' => 'Download papers as PDF and DOCX', 'group' => 'Papers'],
        'history.view'     => ['label' => 'View paper history and open previously generated papers', 'group' => 'Papers'],
        'moderators.add'   => ['label' => 'Add other moderators', 'group' => 'Team'],
        'moderators.remove' => ['label' => 'Remove moderators (only the ones they added)', 'group' => 'Team'],
        'exams.create'     => ['label' => 'Create and edit examinations (drafts)', 'group' => 'Examinations'],
        'exams.publish'    => ['label' => 'Publish, unpublish and cancel examinations', 'group' => 'Examinations'],
        'exams.delete'     => ['label' => 'Delete examinations', 'group' => 'Examinations'],
        'students.manage'  => ['label' => 'Manage students', 'group' => 'Students and courses'],
        'courses.manage'   => ['label' => 'Manage courses and student course assignments', 'group' => 'Students and courses'],
        'results.view'     => ['label' => 'View examination results and analytics', 'group' => 'Results'],
        'results.export'   => ['label' => 'Export examination results', 'group' => 'Results'],
        'results.adjust'   => ['label' => 'Review and adjust examination marks', 'group' => 'Results'],
        'comments.manage' => ['label' => 'Manage student comments', 'group' => 'Students'],
        'logs.view'        => ['label' => 'Access activity logs', 'group' => 'System'],
        'admin.full'       => ['label' => 'Full administrative privileges', 'group' => 'System'],
    ],
];