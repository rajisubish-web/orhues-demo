<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\ClassBatch;
use App\Models\ClassFormat;
use App\Models\GalleryItem;
use App\Models\MasterclassCourse;
use App\Models\MasterclassCurriculum;
use Filament\Forms;
use Illuminate\Support\Str;

/**
 * Mirrors resources/views/pages/masterclass.blade.php and HomeController::masterclass(),
 * in the order the page shows them. Seat bookings are listed under Inquiries → Class Bookings.
 */
class MasterclassPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Training Program';

    protected static ?string $title = 'Training Program page';

    protected static ?int $navigationSort = 31;

    public static function pageSlug(): string
    {
        return 'masterclass';
    }

    protected static function publicRoute(): ?string
    {
        return 'training';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                'Page header',
                description: 'Falls back to the course title and tagline below when left blank.',
            ),

            $this->singleton(
                MasterclassCourse::class,
                'course',
                'Course details',
                [
                    Forms\Components\TextInput::make('title')
                        ->label('Course title')
                        // Required only once the band is in use: on a fresh install
                        // nobody should have to invent a course before they can save
                        // the rest of the page.
                        ->required(fn (Forms\Get $get): bool => collect(
                            ['tagline', 'description', 'price']
                        )->contains(fn (string $field): bool => filled($get($field))))
                        ->maxLength(255),
                    Forms\Components\TextInput::make('tagline')->label('Tagline')->helperText('Shown on the home page class slide.')->maxLength(255),
                    Forms\Components\Textarea::make('description')->label('Description')->helperText('Used for search engines when the page header has no sub-heading.')->rows(3)->columnSpanFull(),
                    Forms\Components\TextInput::make('price')->label('Starting price')->numeric(),
                    Forms\Components\TextInput::make('currency')->label('Currency')->maxLength(8)->default('INR'),
                    Forms\Components\Toggle::make('has_certification')->label('Show the certificate section'),
                    Forms\Components\FileUpload::make('preview_image_path')
                        ->label('Class image')
                        ->helperText('Behind the home page class slide, and the page header when it has no image.')
                        ->disk('public')
                        ->directory('masterclass')
                        ->image()
                        ->coverCrop(1280, 720)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                        ->deletable()
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull(),
                ],
                description: 'The class name and price used on this page, the home page and the booking popup.',
                icon: 'heroicon-o-academic-cap',
            ),

            $this->section('intro', 'Introduction', ['eyebrow', 'heading', 'body' => 'Introduction paragraph']),

            $this->section('formats', 'Training formats heading', ['heading' => 'Line above the format cards']),

            $this->collection(
                ClassFormat::class,
                'formats',
                'Training formats',
                [
                    Forms\Components\Select::make('key')
                        ->label('Format')
                        // FORMATS plus any key already in the table. A Select
                        // silently blanks a value it has no option for, so an
                        // enquiry-only format like "internship" would lose its
                        // key — and with it its batches — on the next save.
                        ->options(fn (): array => $this->classFormatKeyOptions())
                        ->required()
                        ->native(false)
                        ->helperText('Batches and bookings are matched to a format by this.'),
                    Forms\Components\TextInput::make('title')->label('Card title')->required()->maxLength(255),
                    Forms\Components\Toggle::make('is_dated')
                        ->label('Runs as dated batches')
                        ->default(true)
                        ->helperText('On: appears as a card at the top and in the booking form. '
                            .'Off: appears as its own tile under the batch list and takes enquiries '
                            .'instead of seats — this is how the Internship works.'),
                    Forms\Components\TextInput::make('duration_label')->label('Badge on the image')->helperText('e.g. "1 day, in person", or "30 Days" on an enquiry-only offer.')->maxLength(255),
                    Forms\Components\TextInput::make('time_label')->label('Timing')->helperText('e.g. "10:00 AM – 5:00 PM", or "Rolling Intake".')->maxLength(255),
                    Forms\Components\TextInput::make('summary')->label('One-line summary')->maxLength(255)->columnSpanFull(),
                    Forms\Components\TextInput::make('price')->label('Price (₹)')->numeric()->required(),
                    Forms\Components\TextInput::make('price_note')->label('Text after the price')->helperText('e.g. "+ GST", or "On-site at our facility".')->maxLength(255),
                    Forms\Components\TextInput::make('icon')
                        ->label('Icon name')
                        ->helperText('Only used on an enquiry-only tile. A Material Symbols name, e.g. school.')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('cta_label')
                        ->label('Button text')
                        ->placeholder('Enquire')
                        ->helperText('Only used on an enquiry-only tile.')
                        ->maxLength(40),
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Card image')
                        ->disk('public')
                        ->directory('masterclass')
                        ->image()
                        ->coverCrop(1280, 720)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                description: 'The side-by-side cards at the top, the choices in the booking form, and '
                    .'any enquiry-only offer shown under the batch list.',
                icon: 'heroicon-o-rectangle-group',
                uniqueColumns: ['key'],
            ),

            $this->section('glance', 'Training at a glance', ['eyebrow', 'heading']),

            $this->settings('Track record', [
                'masterclass.batches_completed' => ['label' => 'Batches completed', 'help' => 'Digits only, e.g. 21.'],
                'masterclass.students_trained' => ['label' => 'Students trained', 'help' => 'Digits only — the page adds the "+", e.g. 100.'],
            ], description: 'Shown in "Training at a Glance" and above the previous-batch photos.'),

            $this->cards(
                'class_glance',
                'At-a-glance points',
                description: 'The checklist beside the figures. Only the title and icon are shown.',
                hide: ['image_url', 'image_path'],
            ),

            $this->section('batches', 'Upcoming batches heading', ['eyebrow', 'heading', 'body']),

            $this->collection(
                ClassBatch::class,
                'batches',
                'Training batches & seats',
                [
                    Forms\Components\TextInput::make('batch_number')->label('Batch number')->numeric()->required(),
                    Forms\Components\Select::make('format')->label('Format')->options(ClassBatch::FORMATS)->required()->native(false)->default('offline'),
                    Forms\Components\DatePicker::make('starts_on')->label('Start date')->required()->native(false)->displayFormat('j M Y'),
                    Forms\Components\DatePicker::make('ends_on')->label('End date')->helperText('Leave blank for a one-day batch.')->native(false)->displayFormat('j M Y')->afterOrEqual('starts_on'),
                    Forms\Components\TextInput::make('time_label')->label('Timing')->helperText('e.g. "10:00 AM – 5:00 PM".')->maxLength(255),
                    Forms\Components\TextInput::make('location')->label('Location')->helperText('Venue for offline batches, e.g. "Live online (Google Meet)" for online ones.')->maxLength(255),
                    Forms\Components\TextInput::make('total_seats')->label('Total seats')->numeric()->minValue(0)->required(),
                    Forms\Components\TextInput::make('seats_booked')->label('Seats booked (confirmed)')->numeric()->minValue(0)->required()->default(0)
                        ->helperText('Update this as you confirm bookings — the site shows total minus booked as seats left.'),
                    Forms\Components\Select::make('status')->label('Status')->options(ClassBatch::STATUSES)->required()->native(false)->default('open')
                        ->helperText('Mark a finished batch "Completed" to take it off the page.'),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                description: 'Upcoming batches with live seat availability. Past or completed batches hide themselves.',
                icon: 'heroicon-o-calendar-days',
            ),

            $this->section('modules', 'What you will get', ['eyebrow', 'heading', 'body']),

            $this->collection(
                MasterclassCurriculum::class,
                'curriculum',
                'Training modules',
                $this->curriculumSchema(),
                description: 'Shown in the "View Training Modules" popup, with their descriptions.',
                icon: 'heroicon-o-list-bullet',
            ),

            $this->section('students', 'Student experiences heading', ['eyebrow', 'heading', 'body']),

            $this->collection(
                GalleryItem::class,
                'students',
                'Student videos',
                [
                    Forms\Components\Hidden::make('media_type')->default('video'),
                    Forms\Components\TextInput::make('title')->label('Student name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('category')->label('Place')->helperText('e.g. "Kochi, Kerala".')->maxLength(255),
                    Forms\Components\FileUpload::make('video_url')
                        ->label('Video clip')
                        ->helperText('A short MP4 or WebM clip (ideally under 20 MB, portrait 4:5). It plays muted when a visitor hovers the card.')
                        ->disk('public')
                        ->directory('class-students')
                        ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                        ->maxSize(51200)
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('thumbnail_path')
                        ->label('Cover image')
                        ->helperText('Shown before the video plays. Portrait works best.')
                        ->disk('public')
                        ->directory('class-students')
                        ->image()
                        ->imageEditor()
                        ->boundedSize(1000)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('alt_text')->label('Cover description (for screen readers)')->maxLength(255),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                scope: ['page_section' => 'class_students'],
                description: 'Four show at a time; with more than four the row becomes a slider. The seeded ones are samples — replace them with real students (with their permission).',
                icon: 'heroicon-o-video-camera',
            ),

            $this->section('student_photos', 'Student group photos heading', ['heading', 'body']),

            $this->collection(
                GalleryItem::class,
                'student_photos',
                'Student group photos',
                [
                    Forms\Components\Hidden::make('media_type')->default('image'),
                    Forms\Components\TextInput::make('title')->label('Caption')->maxLength(255),
                    Forms\Components\TextInput::make('category')->label('Batch / date')->helperText('e.g. "Batch #21 · Aug 2026".')->maxLength(255),
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Photo')
                        ->disk('public')
                        ->directory('class-student-photos')
                        ->image()
                        ->imageEditor()
                        ->boundedSize(1600)
                        ->required()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('alt_text')->label('Photo description (for screen readers)')->maxLength(255),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                scope: ['page_section' => 'class_student_photos', 'media_type' => 'image'],
                description: 'Group photographs from previous batches, shown under the student clips; they open in the page\'s photo viewer. Until you add one the page shows marked placeholders.',
                icon: 'heroicon-o-photo',
            ),

            $this->section('student_reviews', 'Student review videos heading', ['heading', 'body']),

            $this->collection(
                GalleryItem::class,
                'student_reviews',
                'Student review videos',
                [
                    Forms\Components\Hidden::make('media_type')->default('video'),
                    Forms\Components\TextInput::make('title')->label('Student name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('category')->label('Place')->helperText('e.g. "Kochi, Kerala".')->maxLength(255),
                    Forms\Components\TextInput::make('video_url')
                        ->label('YouTube or Vimeo link')
                        ->helperText('Paste the link and the review plays in a pop-up player. Leave it blank and upload a cover image only if the video is not ready yet.')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('thumbnail_path')
                        ->label('Cover image')
                        ->helperText('Landscape (16:9) works best.')
                        ->disk('public')
                        ->directory('class-student-reviews')
                        ->image()
                        ->imageEditor()
                        ->boundedSize(1280)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('caption')->label('Short summary')->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('alt_text')->label('Cover description (for screen readers)')->maxLength(255),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                scope: ['page_section' => 'class_student_reviews', 'media_type' => 'video'],
                description: 'Longer reviews, shown as landscape cards under the group photos — unlike the clips above, these play with sound. Until you add one the page shows marked placeholders.',
                icon: 'heroicon-o-play-circle',
            ),

            $this->section('affiliation', 'Upcoming affiliation', [
                'eyebrow',
                'heading',
                'body',
                'cta_label' => ['label' => 'Status badge', 'help' => 'e.g. "In progress" — change to "Confirmed" once official. Clear the heading to hide the band.'],
            ]),

            $this->section('book', 'Booking form heading', ['eyebrow', 'heading', 'body']),

            $this->settings('Buttons on this page', [
                'training.book_seat_label' => ['label' => 'Book a seat', 'help' => 'Used by all three. Blank: "Book Your Seat".'],
                'training.view_batch_label' => ['label' => 'View the next batch', 'help' => 'Blank: "View Upcoming Batch".'],
                'training.view_modules_label' => ['label' => 'Open the modules list', 'help' => 'Blank: "View Training Modules".'],
                'training.view_modules_short' => ['label' => 'Open the modules list — phone', 'help' => 'The shorter wording used below 640px. Blank: "View Modules".'],
                'training.syllabus_eyebrow' => ['label' => 'Modules popup — small label', 'help' => 'Blank: "Syllabus".'],
            ]),

            $this->settings('Seats and call-back panel', [
                'training.seat_availability_label' => ['label' => 'Seat panel heading', 'help' => 'Blank: "Seat Availability".'],
                'training.no_open_batch' => ['label' => 'No batch open yet', 'help' => 'Blank: "No open batch right now".'],
                'training.send_anyway_note' => [
                    'label' => 'Note under that',
                    'type' => 'text',
                    'help' => 'Blank: "Send the form anyway — we\'ll reserve you a place in the next batch."',
                ],
                'training.callback_card_title' => ['label' => 'Call-back card title', 'help' => 'Blank: "Prefer to talk first?".'],
                'training.callback_card_body' => [
                    'label' => 'Call-back card message',
                    'type' => 'text',
                    'help' => 'Blank: "Leave your number and our team will call you to answer your questions before you book."',
                ],
            ], description: 'The panel beside the booking form.'),

            $this->settings('"Nothing here yet" messages', [
                'training.no_batches_title' => ['label' => 'No upcoming batches — title', 'help' => 'Blank: "New batch dates coming soon".'],
                'training.no_batches_body' => [
                    'label' => 'No upcoming batches — message',
                    'type' => 'text',
                    'help' => 'Blank: "Book your interest below and we will contact you as soon as the next batch opens."',
                ],
                'training.no_photos_message' => ['label' => 'No batch gallery photos', 'type' => 'text', 'help' => 'Blank: "Photos from our previous batches are coming soon."'],
                'training.no_batch_photos_message' => ['label' => 'No student group photos', 'type' => 'text', 'help' => 'Blank: "Real batch photographs will appear here once they are uploaded."'],
                'training.no_review_message' => ['label' => 'No student review video', 'type' => 'text', 'help' => 'Blank: "A student review will play here once a video is added."'],
                'training.group_photo_label' => ['label' => 'Placeholder tile — group photo', 'help' => 'Blank: "Group photo".'],
                'training.review_video_label' => ['label' => 'Placeholder tile — review video', 'help' => 'Blank: "Review video".'],
                'training.placeholder_label' => ['label' => 'Placeholder tile — caption', 'help' => 'Blank: "Placeholder".'],
            ], description: 'Shown until the matching photos or videos have been uploaded.'),

            $this->section('certificate', 'Certificate', [
                'eyebrow',
                'heading',
                'body',
                'image_path' => ['label' => 'Sample certificate image', 'help' => 'Until one is uploaded the page draws a sample.', 'width' => 1414, 'height' => 1000],
            ]),

            $this->settings('Sample certificate wording', [
                'training.certificate.kicker' => ['label' => 'Small label at the top', 'help' => 'Blank: "Certificate of Completion".'],
                'training.certificate.course_name' => ['label' => 'Course name', 'help' => 'Blank: "Indoor Saffron Cultivation Training".'],
                'training.certificate.preamble' => ['label' => 'Line above the name', 'help' => 'Blank: "This is to certify that".'],
                'training.certificate.name_placeholder' => ['label' => 'Name shown on the sample', 'help' => 'Blank: "Participant Name".'],
                'training.certificate.body' => [
                    'label' => 'Wording underneath',
                    'type' => 'text',
                    'help' => 'Write {modules} where the number of modules should appear. '
                        .'Blank: "has successfully completed the {modules}-module training programme in '
                        .'indoor saffron cultivation conducted by Orhues, Thrissur, Kerala."',
                ],
                'training.certificate.date_label' => ['label' => 'Left signature line', 'help' => 'Blank: "Date".'],
                'training.certificate.signatory_label' => ['label' => 'Right signature line', 'help' => 'Blank: "Director".'],
                'training.certificate.watermark' => ['label' => 'Diagonal watermark', 'help' => 'Blank: "SAMPLE".'],
            ], description: 'Only used while no certificate image is uploaded above — the page draws a '
                .'sample certificate from these words.'),

            $this->section('faq', 'FAQ heading', ['eyebrow', 'heading'], description: 'The questions themselves are edited under Website Pages → FAQs, in the "Saffron Training" group.'),

            $this->settings('FAQ footnote', [
                'training.faq_footnote' => [
                    'label' => 'Line under the questions',
                    'type' => 'text',
                    'help' => 'Blank: "Can\'t find your answer? Our team is happy to talk it through."',
                ],
            ]),

            $this->section('gallery', 'Previous batches heading', ['eyebrow', 'heading']),

            $this->collection(
                GalleryItem::class,
                'batch_gallery',
                'Previous batch photos',
                [
                    Forms\Components\Hidden::make('media_type')->default('image'),
                    Forms\Components\TextInput::make('title')->label('Caption')->maxLength(255),
                    Forms\Components\TextInput::make('category')->label('Batch / date')->helperText('e.g. "Batch #21 · Aug 2026".')->maxLength(255),
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Photo')
                        ->disk('public')
                        ->directory('class-batches')
                        ->image()
                        ->imageEditor()
                        ->boundedSize(1600)
                        ->required()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('alt_text')->label('Photo description (for screen readers)')->maxLength(255),
                    Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
                ],
                scope: ['page_section' => 'class_batches', 'media_type' => 'image'],
                description: 'Genuine photos from previous sessions and workshops.',
                icon: 'heroicon-o-photo',
            ),

            $this->section('final_cta', 'Closing call to action', ['eyebrow', 'heading', 'body']),
        ];
    }

    /**
     * The format keys a row may carry.
     *
     * ClassBatch::FORMATS, plus any key already saved against a format, so a
     * Select cannot blank a value it does not know about. Same reasoning as
     * RecordSchemas::galleryFilterOptions().
     *
     * @return array<string, string>
     */
    protected function classFormatKeyOptions(): array
    {
        $options = ClassBatch::FORMATS;

        foreach (ClassFormat::query()->pluck('key') as $key) {
            $options[$key] ??= Str::headline($key);
        }

        return $options;
    }
}
