AXZ - cPanel PHP + MySQL প্রাথমিক সংস্করণ

গুরুত্বপূর্ণ:
এটি AXZ-এর প্রথম কার্যকর ভিত্তি। চালুর আগে অবশ্যই নিচের ধাপগুলো অনুসরণ করুন।
লাইভ সাইটে ব্যবহারের আগে Hosting-এ SSL/HTTPS চালু করুন এবং আলাদা ব্যাকআপ রাখুন।

১) cPanel > MySQL Database Wizard থেকে Database, User এবং Password তৈরি করুন।
২) phpMyAdmin-এ নতুন Database নির্বাচন করে install.sql Import করুন।
৩) File Manager > public_html-এ ZIP Extract করুন (অথবা axz নামে সাবফোল্ডারে রাখুন)।
৪) config.php ফাইলে DB_HOST, DB_NAME, DB_USER, DB_PASS ঠিকভাবে বসান।
৫) uploads ফোল্ডার writable আছে নিশ্চিত করুন। সাধারণত 755 দিয়ে শুরু করুন; কাজ না করলে Hosting Support-এর নির্দেশনা নিন।
৬) ব্রাউজারে https://আপনার-ডোমেইন/setup-admin.php খুলে প্রথম Admin Username ও শক্তিশালী Password তৈরি করুন।
৭) Admin তৈরি হওয়ার সঙ্গে সঙ্গে File Manager থেকে setup-admin.php DELETE করুন।
৮) Admin Login: /admin/login.php
৯) পেজ তৈরি: Admin Dashboard > নতুন পেজ তৈরি।
১০) মেয়াদ: Expiry Date ফাঁকা রাখলে Never Expire; তারিখ দিলে তারিখ পার হলে পরবর্তী ভিজিটে পেজ Trash-এ যাবে।

গুরুত্বপূর্ণ নিরাপত্তা/সীমাবদ্ধতা:
- এই সংস্করণে Admin Username পরিবর্তনের UI নেই; Password পরিবর্তন আছে। Username পরিবর্তন পরবর্তী ধাপে যোগ করা হবে।
- Two-Factor Authentication, Admin audit log, manual backup/restore UI, bilingual content, categories/সাজঘর, ব্যক্তিত্বের ছবি এবং গুরুত্বপূর্ণ লিংক পরবর্তী ধাপে যোগ করতে হবে।
- মেয়াদোত্তীর্ণ পেজ expire_pages() চালু হওয়ার সময় Trash-এ যায়। নিয়মিত স্বয়ংক্রিয় করার জন্য cPanel Cron Job-এ CLI PHP স্ক্রিপ্ট যুক্ত করা পরবর্তী ধাপে করা হবে।
- Preview-এ PDF ও ছবি ব্রাউজার সমর্থন অনুযায়ী দেখা যাবে।
- ফাইল প্রতি সীমা ১৫ MB; PHP upload_max_filesize ও post_max_size-ও অন্তত 15M/20M করতে হতে পারে।
- Uploads-এ PHP execution বন্ধ রাখা হয়েছে। .htaccess কাজ করছে কি না Hosting-এ যাচাই করুন।
- Restore করলে মেয়াদোত্তীর্ণ তারিখ থাকলে সেটি ফাঁকা করে দেওয়া হয়, যাতে পেজ সঙ্গে সঙ্গে আবার Trash-এ না যায়।
- Production deployment-এর আগে পরীক্ষামূলক ডেটা দিয়ে Create/Edit/Upload/Preview/Download/Trash/Restore/Permanent Delete যাচাই করুন।

এই ZIP-এ থাকা install.sql একবার Import করতে হবে। পুনরায় Import করলে টেবিল তৈরি করতে সমস্যা হতে পারে।
