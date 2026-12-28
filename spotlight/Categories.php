<?php namespace RainLab\Blog\Spotlight;

use Backend;
use RainLab\Blog\Models\Category;
use Backend\Classes\SpotlightResult;
use Backend\Classes\SpotlightSourceBase;

/**
 * Categories provides blog categories to the backend spotlight search
 *
 * @package rainlab\blog
 * @author Alexey Bobkov, Samuel Georges
 */
class Categories extends SpotlightSourceBase
{
    /**
     * @var string label for the results
     */
    public $label = "Blog Categories";

    /**
     * @var string icon for the results
     */
    public $icon = 'icon-list-ul';

    /**
     * @var array permissions required to search
     */
    public $permissions = ['rainlab.blog.access_categories'];

    /**
     * @var string scope handle shared by the blog sources
     */
    public $scope = 'blog';

    /**
     * search
     */
    public function search(string $query, int $limit = 10): array
    {
        return $this->searchModel(
            Category::class,
            ['name', 'slug', 'description'],
            $query,
            fn ($category) => new SpotlightResult([
                'id' => $category->id,
                'title' => $category->name,
                'description' => $category->description ?: $category->slug,
                'url' => Backend::url('rainlab/blog/categories/update/' . $category->id),
            ]),
            $limit
        );
    }
}
