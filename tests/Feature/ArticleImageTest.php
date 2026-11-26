<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_accepts_a_remote_image_url_and_displays_it(): void
    {
        $this->actingAs($this->createUser())
            ->post(route('articles.store'), [
                ...$this->articleData(),
                'image_url' => 'https://images.example.com/products/item.png',
            ])
            ->assertRedirect(route('articles.index'));

        $article = Article::where('code_barre', 'IMG-001')->firstOrFail();
        $this->assertSame('https://images.example.com/products/item.png', $article->image_url);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('src="https://images.example.com/products/item.png"', false);
    }

    public function test_article_accepts_an_uploaded_local_image_and_displays_storage_url(): void
    {
        Storage::fake('public');

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');

        $this->actingAs($this->createUser())
            ->post(route('articles.store'), [
                ...$this->articleData(),
                'code_barre' => 'IMG-002',
                'image' => UploadedFile::fake()->createWithContent('item.png', $png),
            ])
            ->assertRedirect(route('articles.index'));

        $article = Article::where('code_barre', 'IMG-002')->firstOrFail();
        Storage::disk('public')->assertExists($article->image);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('src="'.request()->root().'/storage/articles/', false);

        app()->instance('request', Request::create('http://127.0.0.1:8000/articles/'.$article->id));
        $this->assertStringStartsWith(
            'http://127.0.0.1:8000/storage/articles/',
            $article->image_url
        );
    }

    public function test_image_url_must_use_http_or_https(): void
    {
        $this->actingAs($this->createUser())
            ->from(route('articles.create'))
            ->post(route('articles.store'), [
                ...$this->articleData(),
                'image_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('image_url');
    }

    public function test_local_file_and_remote_url_cannot_be_submitted_together(): void
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');

        $this->actingAs($this->createUser())
            ->from(route('articles.create'))
            ->post(route('articles.store'), [
                ...$this->articleData(),
                'image' => UploadedFile::fake()->createWithContent('item.png', $png),
                'image_url' => 'https://images.example.com/item.png',
            ])
            ->assertSessionHasErrors('image_url');
    }

    public function test_updating_an_article_can_replace_its_image_with_a_remote_url(): void
    {
        $article = Article::create([
            ...$this->articleData(),
            'image' => 'https://images.example.com/old.png',
        ]);

        $this->actingAs($this->createUser())
            ->put(route('articles.update', $article), [
                ...$this->articleData(),
                'code_barre' => 'IMG-001',
                'image_url' => 'https://images.example.com/new.png',
            ])
            ->assertRedirect(route('articles.index'));

        $this->assertSame('https://images.example.com/new.png', $article->fresh()->image_url);
    }

    public function test_updating_an_article_can_remove_a_local_image_and_delete_its_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('articles/old.png', 'image contents');
        $article = Article::create([
            ...$this->articleData(),
            'image' => 'articles/old.png',
        ]);

        $this->actingAs($this->createUser())
            ->put(route('articles.update', $article), [
                ...$this->articleData(),
                'remove_image' => '1',
            ])
            ->assertRedirect(route('articles.index'));

        $this->assertNull($article->fresh()->image);
        Storage::disk('public')->assertMissing('articles/old.png');
    }

    public function test_updating_an_article_can_remove_a_remote_image(): void
    {
        $article = Article::create([
            ...$this->articleData(),
            'image' => 'https://images.example.com/item.png',
        ]);

        $this->actingAs($this->createUser())
            ->put(route('articles.update', $article), [
                ...$this->articleData(),
                'remove_image' => '1',
            ])
            ->assertRedirect(route('articles.index'));

        $this->assertNull($article->fresh()->image);
    }

    public function test_image_cannot_be_removed_and_replaced_in_the_same_update(): void
    {
        $article = Article::create([
            ...$this->articleData(),
            'image' => 'https://images.example.com/item.png',
        ]);

        $this->actingAs($this->createUser())
            ->from(route('articles.edit', $article))
            ->put(route('articles.update', $article), [
                ...$this->articleData(),
                'remove_image' => '1',
                'image_url' => 'https://images.example.com/new.png',
            ])
            ->assertSessionHasErrors('image_url');

        $this->assertSame('https://images.example.com/item.png', $article->fresh()->image);
    }

    public function test_yahoo_image_search_result_link_resolves_to_the_direct_image(): void
    {
        $imageUrl = 'https://static.example.com/products/item.jpg';
        $searchUrl = 'https://fr.images.search.yahoo.com/search/images?imgurl='.rawurlencode($imageUrl);
        $article = Article::create([
            ...$this->articleData(),
            'image' => $searchUrl,
        ]);

        $this->assertSame($imageUrl, $article->image_url);

        $this->actingAs($this->createUser())
            ->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('src="'.$imageUrl.'"', false);
    }

    private function articleData(): array
    {
        return [
            'nom' => 'Article image',
            'prix' => 10,
            'prix_achat' => 5,
            'taux_tva' => 20,
            'quantite_stock' => 5,
            'stock_minimum' => 1,
            'code_barre' => 'IMG-001',
            'is_actif' => 1,
        ];
    }

    private function createUser(): User
    {
        return User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }
}
