<?php

namespace Sunnysideup\ImageGalleryBasic;

use Sunnysideup\PrettyPhoto\PrettyPhoto;
use PageController;

class ImageGalleryPageController extends PageController
{
    private static $allowed_actions = [
        "updateimagegalleryentries" => "ADMIN"
    ];

    protected function init()
    {
        parent::init();
        if (class_exists(PrettyPhoto::class)) {
            PrettyPhoto::include_code();
        }
    }

    public function updateimagegalleryentries()
    {
        $this->data()->write();
        return [];
    }
}
