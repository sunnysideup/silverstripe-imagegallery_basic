<?php

declare(strict_types=1);

namespace Sunnysideup\ImageGalleryBasic;

use Page;

use Sunnysideup\ImageGalleryBasic\ImageGalleryPage;

class ImageGalleryHolder extends Page
{
    private static $table_name = 'ImageGalleryHolder';

    private static $cms_icon = 'sunnysideup/imagegallery_basic: client/images/treeicons/ImageGalleryHolder-file.gif';

    private static $allowed_children = [ImageGalleryPage::class];

    private static $default_child = ImageGalleryPage::class;

    private static $class_description = "This page is the parent page for image galleries. ";
}
