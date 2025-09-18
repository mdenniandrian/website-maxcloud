    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::create('hero_sections', function (Blueprint $table) {
                $table->id();
                $table->string('tag')->nullable(); // e.g., "#1 Cloud Hosting"
                $table->string('title'); // Judul utama
                $table->text('subtitle'); // Deskripsi di bawah judul
                $table->string('button_text_1')->nullable(); // Teks tombol utama
                $table->string('button_link_1')->nullable(); // Link tombol utama
                $table->string('button_text_2')->nullable(); // Teks tombol sekunder
                $table->string('button_link_2')->nullable(); // Link tombol sekunder
                $table->string('image_path')->nullable(); // Path gambar ilustrasi
                $table->boolean('is_active')->default(false); // Untuk menandai mana yang aktif
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('hero_sections');
        }
    };
    
