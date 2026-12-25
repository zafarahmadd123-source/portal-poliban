<?php

namespace App\Http\Controllers\Admin;

class AnnouncementController extends PostController
{
    protected string $postType = 'pengumuman';

    protected string $routePrefix = 'announcements';

    protected string $viewPrefix = 'admin.posts';

    protected string $moduleTitle = 'Pengumuman';
}
