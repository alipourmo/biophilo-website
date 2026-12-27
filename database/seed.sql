-- Biophilo initial Persian demo content. Import into a fresh installation.
-- Community profiles and instructor names are intentionally marked as samples.

SET NAMES utf8mb4;

INSERT INTO categories (id, parent_id, name, slug, description, scope, display_order, is_active) VALUES
(1, NULL, 'ژنتیک', 'genetics', 'مفاهیم انتقال صفات، تنوع ژنتیکی و تحلیل داده‌های ژنتیکی.', 'science', 10, 1),
(2, NULL, 'ژنومیک', 'genomics', 'مطالعه ژنوم، توالی‌یابی و تحلیل داده‌های ژنومی.', 'science', 20, 1),
(3, NULL, 'بیوتکنولوژی', 'biotechnology', 'کاربرد علوم زیستی در دارو، کشاورزی و صنعت.', 'science', 30, 1),
(4, NULL, 'بیوانفورماتیک', 'bioinformatics', 'ابزارها و روش‌های محاسباتی برای پرسش‌های زیستی.', 'science', 40, 1),
(5, NULL, 'زیست‌شناسی سلولی و مولکولی', 'cell-molecular-biology', 'ساختار، عملکرد و برهم‌کنش‌های مولکول‌های زیستی.', 'science', 50, 1),
(6, NULL, 'میکروبیولوژی', 'microbiology', 'باکتری‌ها، قارچ‌ها، ویروس‌ها و میکروبیوم.', 'science', 60, 1),
(7, NULL, 'بیوشیمی', 'biochemistry', 'ساختار و واکنش‌های مولکول‌های زیستی.', 'science', 70, 1),
(8, NULL, 'ایمونولوژی', 'immunology', 'سامانه ایمنی و برهم‌کنش آن با عوامل بیماری‌زا.', 'science', 80, 1),
(9, NULL, 'سایر حوزه‌ها', 'other-fields', 'حوزه‌های دیگر علوم زیستی.', 'science', 90, 1),
(10, NULL, 'مقالات آموزشی', 'educational', 'مقالات آموزشی برای یادگیری مفاهیم پایه.', 'article_type', 10, 1),
(11, NULL, 'مقالات تخصصی', 'specialist', 'مقالات تخصصی برای پژوهشگران و متخصصان.', 'article_type', 20, 1),
(12, NULL, 'تحلیل پژوهش‌ها', 'research-analysis', 'تحلیل و تفسیر پژوهش‌های علمی.', 'article_type', 30, 1),
(13, NULL, 'اخبار علمی', 'news', 'اخبار و گزارش‌های علمی.', 'article_type', 40, 1),
(14, NULL, 'راهنمای ابزارها', 'tutorial', 'راهنمای کاربردی ابزارها و پایگاه‌های داده.', 'article_type', 50, 1),
(15, NULL, 'مرورهای علمی', 'review', 'مرور ساختاریافته مطالب علمی.', 'article_type', 60, 1);

INSERT INTO tags (id, name, slug) VALUES
(1, 'NGS', 'ngs'), (2, 'CRISPR', 'crispr'), (3, 'تحلیل داده', 'data-analysis'),
(4, 'پروتئین', 'protein'), (5, 'پایگاه داده', 'databases'), (6, 'طراحی پرایمر', 'primer-design'),
(7, 'زیست‌فناوری دارویی', 'drug-biotechnology'), (8, 'Python', 'python'), (9, 'R', 'r');

INSERT INTO articles (id, title, slug, excerpt, body, featured_image, author_name, article_type, difficulty, status, is_featured, reading_time, published_at, created_at, updated_at) VALUES
(1, 'توالی‌یابی نسل جدید (NGS) چیست و چه کاربردهایی دارد؟', 'what-is-ngs', 'از آماده‌سازی کتابخانه تا تحلیل داده: نگاهی کاربردی به توالی‌یابی نسل جدید و نقش آن در پژوهش‌های زیستی.', '<p>توالی‌یابی نسل جدید یا <span dir="ltr">NGS</span> به مجموعه‌ای از فناوری‌ها گفته می‌شود که امکان خواندن حجم زیادی از توالی‌های DNA یا RNA را در مدت نسبتاً کوتاه فراهم می‌کنند.</p><h2>کاربردهای اصلی</h2><ul><li>شناسایی تنوع ژنتیکی و جهش‌ها</li><li>تحلیل بیان ژن با <span dir="ltr">RNA-seq</span></li><li>مطالعه میکروبیوم و تنوع گونه‌ها</li></ul><h2>از نمونه تا نتیجه</h2><p>مراحل معمول شامل آماده‌سازی نمونه، ساخت کتابخانه، توالی‌یابی و کنترل کیفیت داده‌هاست. تفسیر نهایی به پرسش پژوهش و کیفیت نمونه بستگی دارد.</p><pre dir="ltr"><code>FASTQ → QC → Alignment → Variant calling</code></pre>', 'assets/img/article-ngs.svg', 'تحریریه Biophilo', 'educational', 'beginner', 'published', 1, 7, '2026-12-20 10:00:00', '2026-12-20 10:00:00', '2026-12-20 10:00:00'),
(2, 'آشنایی با CRISPR-Cas9 و ویرایش ژنوم', 'crispr-cas9-genome-editing', 'مبانی ویرایش هدفمند ژنوم، اجزای سامانه CRISPR-Cas9 و نکات مهم در تفسیر نتایج.', '<p><span dir="ltr">CRISPR-Cas9</span> یک ابزار مولکولی برای تغییر هدفمند توالی DNA است. این سامانه از یک راهنمای RNA و آنزیم Cas9 برای شناسایی توالی هدف استفاده می‌کند.</p><h2>مفاهیم کلیدی</h2><p>طراحی راهنما، کارایی برش، ترمیم DNA و کنترل‌های آزمایشگاهی از نکات مهم در هر مطالعه هستند. نتایج باید در چارچوب کنترل‌های مناسب تفسیر شوند.</p><h2>کاربردها</h2><ul><li>مطالعه عملکرد ژن</li><li>مدل‌سازی بیماری</li><li>پژوهش‌های اصلاح ژنتیکی</li></ul>', 'assets/img/article-crispr.svg', 'تحریریه Biophilo', 'specialist', 'intermediate', 'published', 1, 8, '2026-12-18 10:00:00', '2026-12-18 10:00:00', '2026-12-18 10:00:00'),
(3, 'تفاوت WGS، WES و RNA-seq', 'wgs-wes-rna-seq', 'سه رویکرد توالی‌یابی، پرسش‌های متفاوت و خروجی‌های متفاوتی دارند؛ تفاوت آن‌ها را بشناسید.', '<p><span dir="ltr">WGS</span> کل ژنوم، <span dir="ltr">WES</span> نواحی کدکننده پروتئین و <span dir="ltr">RNA-seq</span> بیان ژن را هدف قرار می‌دهند.</p><h2>کدام روش مناسب است؟</h2><p>انتخاب روش به پرسش پژوهش، بودجه، نوع نمونه و به عمق پوشش مورد نیاز بستگی دارد. هیچ روش به‌صورت جهانی بهترین گزینه برای همه پرسش‌ها نیست.</p><table><thead><tr><th>روش</th><th>هدف اصلی</th></tr></thead><tbody><tr><td dir="ltr">WGS</td><td>بررسی گسترده ژنوم</td></tr><tr><td dir="ltr">WES</td><td>نواحی کدکننده</td></tr><tr><td dir="ltr">RNA-seq</td><td>بیان ژن</td></tr></tbody></table>', 'assets/img/article-seq.svg', 'تحریریه Biophilo', 'educational', 'intermediate', 'published', 0, 6, '2026-12-15 10:00:00', '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(4, 'نقش بیوانفورماتیک در پژوهش‌های سرطان', 'bioinformatics-cancer-research', 'تحلیل داده‌های ژنومی و پروتئینی چگونه به پرسش‌های پژوهش سرطان کمک می‌کند؟', '<p>بیوانفورماتیک به پژوهشگران کمک می‌کند داده‌های بزرگ ژنومی، ترانسکریپتومیک و پروتئینی را سازمان‌دهی و تحلیل کنند.</p><h2>نمونه پرسش‌ها</h2><ul><li>کدام ژن‌ها در نمونه‌های بیمار و سالم متفاوت بیان می‌شوند؟</li><li>چه شبکه‌های پروتئینی با فرایند بیماری مرتبط هستند؟</li></ul><p>نتایج محاسباتی نیازمند اعتبارسنجی آزمایشگاهی و بررسی سوگیری‌های داده هستند.</p>', 'assets/img/article-cancer.svg', 'تحریریه Biophilo', 'research-analysis', 'advanced', 'published', 0, 9, '2026-12-12 10:00:00', '2026-12-12 10:00:00', '2026-12-12 10:00:00'),
(5, 'آشنایی با پایگاه داده GEO', 'introduction-to-geo', 'GEO مخزنی برای داده‌های بیان ژن و سایر داده‌های تابعی است؛ ساختار آن را بشناسید.', '<p>پایگاه <span dir="ltr">Gene Expression Omnibus</span> یا GEO محل ثبت و اشتراک‌گذاری مجموعه‌داده‌های تابعی است.</p><h2>چرا ثبت داده مهم است؟</h2><p>ثبت متاداده و داده‌های خام، قابلیت بازتولید تحلیل و استفاده مجدد توسط جامعه علمی را افزایش می‌دهد.</p><p><a href="https://www.ncbi.nlm.nih.gov/geo/" target="_blank" rel="noopener noreferrer" dir="ltr">ncbi.nlm.nih.gov/geo</a></p>', 'assets/img/article-geo.svg', 'تحریریه Biophilo', 'tutorial', 'beginner', 'published', 0, 5, '2026-12-10 10:00:00', '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(6, 'تحلیل شبکه‌های پروتئینی با STRING', 'protein-network-string', 'با پایگاه STRING چگونه برهم‌کنش‌های پروتئینی را بررسی و شبکه‌ها را تفسیر کنیم؟', '<p><span dir="ltr">STRING</span> اطلاعات برهم‌کنش و ارتباط پروتئین‌ها را در یک چارچوب شبکه‌ای فراهم می‌کند.</p><h2>گام‌های اولیه</h2><ol><li>فهرست ژن‌ها یا پروتئین‌ها را آماده کنید.</li><li>شناسه‌ها را با پایگاه‌های مرجع تطبیق دهید.</li><li>شبکه را با معیارهای معیارهای اطمینان مناسب بررسی کنید.</li></ol><p>اتصال در شبکه به معنی اثبات برهم‌کنش مستقیم نیست و باید در متن پژوهش تفسیر شود.</p>', 'assets/img/article-string.svg', 'تحریریه Biophilo', 'tutorial', 'intermediate', 'published', 0, 7, '2026-12-08 10:00:00', '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(7, 'اصول طراحی پرایمر در زیست‌شناسی مولکولی', 'primer-design-principles', 'طول، دمای اتصال، اختصاصیت و ساختار دوم از عوامل مهم در طراحی پرایمر هستند.', '<p>طراحی پرایمر نیازمند توجه هم‌زمان به اختصاصیت، دمای اتصال و عدم تشکیل ساختارهای ناخواسته است.</p><h2>نکات عمومی</h2><ul><li>طول و محتوای GC را در محدوده مناسب نگه دارید.</li><li>از همولوژی با سایر نواحی ژنوم مطمئن شوید.</li><li>کنترل مثبت و منفی را در طراحی آزمایش در نظر بگیرید.</li></ul>', 'assets/img/article-primer.svg', 'تحریریه Biophilo', 'educational', 'intermediate', 'published', 0, 6, '2026-12-05 10:00:00', '2026-12-05 10:00:00', '2026-12-05 10:00:00'),
(8, 'زیست‌فناوری دارویی و تولید پروتئین‌های نوترکیب', 'biopharmaceutical-recombinant-proteins', 'مروری بر مسیر تولید پروتئین‌های نوترکیب از طراحی سازه تا کنترل کیفیت.', '<p>تولید پروتئین نوترکیب شامل طراحی سازه ژنتیکی، انتخاب سیستم بیان، خالص‌سازی و کنترل کیفیت است.</p><h2>کنترل کیفیت</h2><p>شناسایی، خلوص، فعالیت زیستی و ایمنی محصول از جنبه‌های مهم ارزیابی هستند. هر مرحله باید با مستندات مناسب ثبت شود.</p>', 'assets/img/article-biopharma.svg', 'تحریریه Biophilo', 'review', 'advanced', 'published', 0, 8, '2026-12-02 10:00:00', '2026-12-02 10:00:00', '2026-12-02 10:00:00');

INSERT INTO courses (id, title, slug, excerpt, description, instructor_name, cover_image, level, duration, price, is_free, curriculum, learning_objectives, prerequisites, status, is_featured, published_at, created_at, updated_at) VALUES
(1, 'مبانی بیوانفورماتیک', 'fundamentals-of-bioinformatics', 'آغاز مسیر تحلیل داده‌های زیستی با مفاهیم پایگاه داده، توالی و ابزارهای پایه.', 'این دوره نمونه، مفاهیم پایه بیوانفورماتیک و مسیر یادگیری عملی را معرفی می‌کند.', 'مدرس نمونه Biophilo', 'assets/img/course-bioinformatics.svg', 'beginner', '۶ هفته · ۱۲ جلسه', 0, 1, 'مبانی زیست‌شناسی مولکولی
ساختار فایل‌های توالی
ابزارهای آنلاین تحلیل
پروژه پایانی نمونه', 'شناخت فایل‌های توالی و انتخاب ابزار مناسب برای پرسش اولیه.', 'آشنایی مقدماتی با زیست‌شناسی سلولی و مولکولی.', 'published', 1, '2026-12-19 10:00:00', '2026-12-19 10:00:00', '2026-12-19 10:00:00'),
(2, 'تحلیل داده‌های ژنومی با ابزارهای کاربردی', 'genomic-data-analysis-tools', 'از کنترل کیفیت تا تفسیر اولیه داده‌های توالی‌یابی.', 'دوره نمونه برای آشنایی با گردش کار تحلیل داده‌های ژنومی و ابزارهای رایج.', 'مدرس نمونه Biophilo', 'assets/img/course-genomics.svg', 'intermediate', '۸ هفته · ۱۶ جلسه', 0, 1, 'کنترل کیفیت داده
ترازبندی توالی
شناسایی تنوع
تفسیر نتایج', 'گردش کار اولیه تحلیل داده ژنومی را بشناسید.', 'مبانی بیوانفورماتیک و آشنایی با خط فرمان.', 'published', 1, '2026-12-17 10:00:00', '2026-12-17 10:00:00', '2026-12-17 10:00:00'),
(3, 'مقدمات R برای تحلیل داده‌های زیستی', 'r-for-biological-data', 'یادگیری ساختارهای داده، تجسم و تحلیل آماری پایه با R.', 'دوره نمونه برای شروع کار با R و آماده‌سازی داده‌های زیستی.', 'مدرس نمونه Biophilo', 'assets/img/course-r.svg', 'beginner', '۴ هفته · ۸ جلسه', 0, 1, 'ساختارهای داده در R
خواندن و پاک‌سازی داده
نمودارها
تحلیل توصیفی', 'با مفاهیم پایه R و تجسم داده آشنا شوید.', 'نیاز به پیش‌نیاز برنامه‌نویسی نیست.', 'published', 0, '2026-12-14 10:00:00', '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(4, 'آشنایی با تکنیک‌های مهندسی ژنتیک', 'genetic-engineering-techniques', 'مفاهیم کلونینگ، انتقال ژن و ملاحظات ایمنی در پژوهش.', 'دوره نمونه برای آشنایی با اصول مهندسی ژنتیک و کاربردهای آن.', 'مدرس نمونه Biophilo', 'assets/img/course-genetic-engineering.svg', 'intermediate', '۶ هفته · ۱۰ جلسه', 0, 1, 'ناقل‌های کلونینگ
انتقال ژن
غربالگری
ملاحظات ایمنی', 'مراحل کلی مهندسی ژنتیک را شرح دهید.', 'آشنایی با زیست‌شناسی مولکولی.', 'published', 0, '2026-12-11 10:00:00', '2026-12-11 10:00:00', '2026-12-11 10:00:00');

INSERT INTO resources (id, name, slug, description, purpose, applications, resource_type, access_type, external_url, image, status, is_featured, published_at, created_at, updated_at) VALUES
(1, 'NCBI', 'ncbi', 'مرجع گسترده‌ای برای توالی‌ها، ژن‌ها، مقالات و پایگاه‌های زیستی.', 'دسترسی به منابع و ابزارهای ملی مرکز اطلاعات بیوتکنولوژی.', 'جست‌وجوی ژن، توالی، PubMed و Gene.', 'database', 'free', 'https://www.ncbi.nlm.nih.gov/', 'assets/img/resource-ncbi.svg', 'published', 1, '2026-12-20 10:00:00', '2026-12-20 10:00:00', '2026-12-20 10:00:00'),
(2, 'Ensembl', 'ensembl', 'پایگاه ژنوم و آنوتیشن برای گونه‌های مختلف.', 'بررسی توالی، ژن و تنوع در چارچوب آنوتیشن ژنوم.', 'جست‌وجوی ژن، مقایسه توالی و داده‌های واریانت.', 'database', 'free', 'https://www.ensembl.org/', 'assets/img/resource-ensembl.svg', 'published', 1, '2026-12-18 10:00:00', '2026-12-18 10:00:00', '2026-12-18 10:00:00'),
(3, 'UCSC Genome Browser', 'ucsc-genome-browser', 'مرورگر تعاملی ژنوم برای مشاهده توالی و آنوتیشن‌ها.', 'نمایش نواحی ژنومی و لایه‌های مختلف داده.', 'بررسی ژن، واریانت و داده‌های توالی‌یابی.', 'tool', 'free', 'https://genome.ucsc.edu/', 'assets/img/resource-ucsc.svg', 'published', 1, '2026-12-16 10:00:00', '2026-12-16 10:00:00', '2026-12-16 10:00:00'),
(4, 'STRING', 'string', 'پایگاه برهم‌کنش‌ها و شبکه‌های پروتئینی.', 'بررسی ارتباطات شناخته‌شده یا پیش‌بینی‌شده بین پروتئین‌ها.', 'ساخت شبکه و تحلیل enrichment.', 'database', 'free', 'https://string-db.org/', 'assets/img/resource-string.svg', 'published', 1, '2026-12-13 10:00:00', '2026-12-13 10:00:00', '2026-12-13 10:00:00'),
(5, 'UniProt', 'uniprot', 'مرجع جامع توالی و عملکرد پروتئین‌ها.', 'دسترسی به اطلاعات پروتئین، خانواده‌ها و برهم‌کنش‌ها.', 'جست‌وجوی پروتئین و آنوتیشن عملکردی.', 'database', 'free', 'https://www.uniprot.org/', 'assets/img/resource-uniprot.svg', 'published', 0, '2026-12-09 10:00:00', '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(6, 'GEO', 'geo', 'مخزن داده‌های بیان ژن و داده‌های تابعی.', 'اشتراک‌گذاری و جست‌وجوی مجموعه‌داده‌های تابعی.', 'یافتن داده‌های RNA-seq و میکرواری.', 'database', 'free', 'https://www.ncbi.nlm.nih.gov/geo/', 'assets/img/resource-geo.svg', 'published', 0, '2026-12-07 10:00:00', '2026-12-07 10:00:00', '2026-12-07 10:00:00'),
(7, 'Galaxy', 'galaxy', 'پلتفرم گردش کار محاسباتی برای تحلیل داده‌های زیستی.', 'اجرا و اشتراک‌گذاری مراحل تحلیل بدون نیاز به برنامه‌نویسی پیشرفته.', 'کنترل کیفیت، ترازبندی و تحلیل NGS.', 'software', 'free', 'https://galaxyproject.org/', 'assets/img/resource-galaxy.svg', 'published', 0, '2026-12-04 10:00:00', '2026-12-04 10:00:00', '2026-12-04 10:00:00');

INSERT INTO learning_paths (id, title, slug, description, target_audience, difficulty, status, is_featured, published_at, created_at, updated_at) VALUES
(1, 'مسیر یادگیری بیوانفورماتیک', 'bioinformatics-learning-path', 'از مفاهیم زیست‌شناسی تا تحلیل توالی و پروژه عملی.', 'دانشجویان و علاقه‌مندان به تحلیل داده‌های زیستی.', 'beginner', 'published', 1, '2026-12-20 10:00:00', '2026-12-20 10:00:00', '2026-12-20 10:00:00'),
(2, 'مسیر تحلیل داده‌های ژنومی', 'genomic-data-learning-path', 'گردش کار تحلیل داده‌های NGS از کنترل کیفیت تا تفسیر اولیه.', 'پژوهشگران و دانشجویان ژنومیک.', 'intermediate', 'published', 1, '2026-12-17 10:00:00', '2026-12-17 10:00:00', '2026-12-17 10:00:00'),
(3, 'مسیر آشنایی با بیوتکنولوژی', 'biotechnology-learning-path', 'آشنایی با کاربردهای بیوتکنولوژی در دارو، کشاورزی و صنعت.', 'دانشجویان و تازه‌واردان به صنعت زیستی.', 'beginner', 'published', 0, '2026-12-11 10:00:00', '2026-12-11 10:00:00', '2026-12-11 10:00:00');

INSERT INTO learning_path_items (id, learning_path_id, content_type, content_id, stage_order, stage_title, stage_description) VALUES
(1, 1, NULL, NULL, 1, 'مبانی زیست‌شناسی', 'مروری بر DNA، RNA و سازوکار بیان ژن.'),
(2, 1, 'article', 1, 2, 'آشنایی با NGS', 'مبانی توالی‌یابی نسل جدید و انواع خروجی‌ها.'),
(3, 1, 'course', 1, 3, 'مبانی بیوانفورماتیک', 'آشنایی با فایل‌های توالی و ابزارهای پایه.'),
(4, 1, 'resource', 1, 4, 'کاوش در NCBI', 'جست‌وجوی ژن و توالی در پایگاه NCBI.'),
(5, 1, 'article', 6, 5, 'تحلیل شبکه پروتئینی', 'آشنایی با STRING و تفسیر شبکه.'),
(6, 1, NULL, NULL, 6, 'پروژه نمونه', 'انتخاب یک پرسش کوچک و مستندسازی مراحل تحلیل.'),
(7, 2, 'article', 3, 1, 'انتخاب روش توالی‌یابی', 'مقایسه WGS، WES و RNA-seq.'),
(8, 2, 'course', 2, 2, 'تحلیل داده‌های ژنومی', 'گردش کار کنترل کیفیت و ترازبندی.'),
(9, 2, 'resource', 3, 3, 'مرور ژنوم در UCSC', 'مشاهده نواحی ژنومی و آنوتیشن‌ها.'),
(10, 2, 'resource', 6, 4, 'داده‌های GEO', 'یافتن مجموعه‌داده‌های عمومی برای تمرین.'),
(11, 3, 'article', 8, 1, 'پروتئین‌های نوترکیب', 'مروری بر تولید و کنترل کیفیت.'),
(12, 3, 'course', 4, 2, 'مهندسی ژنتیک', 'مفاهیم کلونینگ و انتقال ژن.'),
(13, 3, 'resource', 5, 3, 'اطلاعات پروتئین در UniProt', 'جست‌وجوی توالی و عملکرد پروتئین.');

INSERT INTO experts (id, full_name, slug, title, biography, institution, profile_image, website, research_interests, expertise, publications, status, is_featured, published_at, created_at, updated_at) VALUES
(1, 'سارا مرادی (نمونه)', 'sara-moradi-demo', 'پژوهشگر نمونه علوم زیستی', 'این پروفایل نمونه و کاملاً فرضی است تا ساختار دایرکتوری جامعه علمی را نشان دهد.', 'پژوهشگاه فرضی زیست‌شناسی', 'assets/img/profile-sara.svg', '', 'ژنومیک و بیوانفورماتیک', 'تحلیل داده‌های توالی', 'اطلاعات انتشارات پس از تأیید واقعی اضافه می‌شود.', 'published', 1, '2026-12-19 10:00:00', '2026-12-19 10:00:00', '2026-12-19 10:00:00'),
(2, 'امیر رضایی (نمونه)', 'amir-rezaei-demo', 'متخصص نمونه بیوتکنولوژی', 'پروفایل نمایشی برای نمایش حوزه تخصص و علاقه‌های پژوهشی؛ هویت واقعی ندارد.', 'شرکت فرضی زیست‌فناوری', 'assets/img/profile-amir.svg', '', 'زیست‌فناوری دارویی', 'پروتئین‌های نوترکیب', 'اطلاعات انتشارات پس از تأیید واقعی اضافه می‌شود.', 'published', 0, '2026-12-16 10:00:00', '2026-12-16 10:00:00', '2026-12-16 10:00:00'),
(3, 'نگار کریمی (نمونه)', 'negin-karimi-demo', 'نویسنده نمونه رسانه علمی', 'این نام و سازمان وابسته فرضی‌اند و صرفاً برای آزمایش چیدمان پروفایل استفاده شده‌اند.', 'رسانه فرضی علم و زندگی', 'assets/img/profile-negar.svg', '', 'آموزش علم و ارتباطات علمی', 'تولید محتوای تخصصی', 'نمونه محتوای منتشرشده در نسخه نمایشی.', 'published', 0, '2026-12-12 10:00:00', '2026-12-12 10:00:00', '2026-12-12 10:00:00'),
(4, 'رضانوری (نمونه)', 'reza-noori-demo', 'مشارکت‌کننده نمونه داده', 'پروفایل فرضی برای نمایش نقش مشارکت‌کنندگان در پروژه‌های علمی.', 'آزمایشگاه فرضی داده‌های زیستی', 'assets/img/profile-reza.svg', '', 'داده‌های ژنومی و متن‌باز', 'گردش کارهای محاسباتی', 'جزئیات واقعی پس از تأیید اضافه می‌شود.', 'published', 0, '2026-12-06 10:00:00', '2026-12-06 10:00:00', '2026-12-06 10:00:00');

INSERT INTO content_categories (content_type, content_id, category_id) VALUES
('article', 1, 2), ('article', 1, 4), ('article', 2, 1), ('article', 2, 5), ('article', 3, 2), ('article', 3, 4),
('article', 4, 4), ('article', 4, 8), ('article', 5, 4), ('article', 5, 2), ('article', 6, 5), ('article', 6, 7),
('article', 7, 5), ('article', 7, 7), ('article', 8, 3), ('article', 8, 7),
('course', 1, 4), ('course', 2, 2), ('course', 2, 4), ('course', 3, 4), ('course', 4, 1), ('course', 4, 3),
('resource', 1, 4), ('resource', 2, 2), ('resource', 3, 2), ('resource', 4, 5), ('resource', 5, 7), ('resource', 6, 2), ('resource', 7, 4),
('learning_path', 1, 4), ('learning_path', 2, 2), ('learning_path', 3, 3),
('expert', 1, 2), ('expert', 1, 4), ('expert', 2, 3), ('expert', 3, 9), ('expert', 4, 2);

INSERT INTO content_tags (content_type, content_id, tag_id) VALUES
('article', 1, 1), ('article', 2, 2), ('article', 3, 1), ('article', 4, 3), ('article', 5, 5), ('article', 6, 5), ('article', 7, 6), ('article', 8, 7),
('course', 1, 8), ('course', 2, 3), ('course', 3, 9), ('course', 4, 2);

UPDATE courses SET format = 'webinar' WHERE id = 3;
UPDATE courses SET format = 'workshop' WHERE id = 4;
UPDATE courses SET target_audience = 'دانشجویان و تازه‌واردان به بیوانفورماتیک' WHERE id = 1;
UPDATE courses SET target_audience = 'پژوهشگران و دانشجویانی که با داده‌های NGS کار می‌کنند' WHERE id = 2;
UPDATE courses SET target_audience = 'علاقه‌مندان به برنامه‌نویسی و تحلیل داده‌های زیستی' WHERE id = 3;
UPDATE courses SET target_audience = 'دانشجویان زیست‌شناسی مولکولی و مهندسی ژنتیک' WHERE id = 4;

INSERT INTO site_settings (setting_key, setting_value, updated_at) VALUES
('site_title', 'Biophilo | پل علوم زیستی', CURRENT_TIMESTAMP),
('site_description', 'دانش، مهارت‌ها و منابع علوم زیستی را در یک پلتفرم یکپارچه کشف کن.', CURRENT_TIMESTAMP),
('contact_email', 'hello@example.com', CURRENT_TIMESTAMP),
('footer_about', 'Biophilo یک پلتفرم نمایشی برای اتصال دانش، یادگیری و منابع علوم زیستی است.', CURRENT_TIMESTAMP),
('social_instagram', '', CURRENT_TIMESTAMP),
('social_linkedin', '', CURRENT_TIMESTAMP),
('seo_defaults', 'Biophilo؛ رسانه علمی، آکادمی و منابع علوم زیستی.', CURRENT_TIMESTAMP),
('brand_name', 'Biophilo', CURRENT_TIMESTAMP),
('brand_tagline', 'پل علوم زیستی', CURRENT_TIMESTAMP),
('brand_logo', 'assets/img/biophilo-logo.png', CURRENT_TIMESTAMP),
('brand_primary_color', '#8B5CF6', CURRENT_TIMESTAMP),
('brand_secondary_color', '#3B82F6', CURRENT_TIMESTAMP),
('brand_accent_color', '#B6F36B', CURRENT_TIMESTAMP),
('brand_background_color', '#090A12', CURRENT_TIMESTAMP),
('brand_text_color', '#F4F5FA', CURRENT_TIMESTAMP),
('brand_font', 'kamand', CURRENT_TIMESTAMP);
