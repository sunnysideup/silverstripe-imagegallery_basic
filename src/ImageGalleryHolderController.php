<?php

declare(strict_types=1);

namespace Sunnysideup\ImageGalleryBasic;

use PageController;

use Sunnysideup\ImageGalleryBasic\ImageGalleryPage;

class ImageGalleryHolderController extends PageController
{
    public function MyChildGalleries()
    {
        return ImageGalleryPage::get()->filter(["ParentID" => $this->ID, "ShowInSearch" => 1]);
    }
}
