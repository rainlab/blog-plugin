<?php namespace RainLab\Blog\Spotlight;

use Backend;
use RainLab\Blog\Models\Post;
use Backend\Classes\SpotlightResult;
use Backend\Classes\SpotlightSourceBase;

/**
 * Posts provides blog posts to the backend spotlight search
 *
 * @package rainlab\blog
 * @author Alexey Bobkov, Samuel Georges
 */
class Posts extends SpotlightSourceBase
{
    /**
     * @var string label for the results
     */
    public $label = "Blog Posts";

    /**
     * @var string icon for the results
     */
    public $icon = 'icon-pencil';

    /**
     * @var array permissions required to search
     */
    public $permissions = ['rainlab.blog.access_posts'];

    /**
     * @var string scope handle shared by the blog sources
     */
    public $scope = 'blog';

    /**
     * @var string scopeLabel for the blog scope
     */
    public $scopeLabel = "Blog";

    /**
     * @var string scopeIcon for the blog scope
     */
    public $scopeIcon = 'icon-pencil';

    /**
     * search
     */
    public function search(string $query, int $limit = 10): array
    {
        return $this->searchModel(
            Post::class,
            ['title', 'slug', 'excerpt'],
            $query,
            fn ($post) => new SpotlightResult([
                'id' => $post->id,
                'title' => $post->title,
                'description' => $post->excerpt ?: $post->slug,
                'url' => Backend::url('rainlab/blog/posts/update/' . $post->id),
                'meta' => $post->published ? __("Published") : __("Draft"),
            ]),
            $limit
        );
    }
}
