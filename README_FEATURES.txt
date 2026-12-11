CAREERBRIDGE FEATURE UPDATE — deployed under /a/

IMPORTANT: Keep your working config.php unchanged. Do not overwrite it.
1. Back up your database.
2. In phpMyAdmin select if0_40148538_project and run database_migration_features.sql ONCE.
3. Upload/replace all files from this update ZIP into htdocs/a, preserving folders. Do not overwrite config.php.
4. Ensure uploads/cv exists and PHP can write to it. Included .htaccess blocks direct access.
5. Students: Dashboard > My profile > upload PDF/DOC/DOCX CV (max 5 MB).
6. Recruiters: newly posted internships are pending admin approval. Applicant list includes Open CV.
7. Admin: /a/admin/index.php can approve, reject or delete internship listings.
8. CV viewing is authorized server-side. Recruiters can only access CVs for applicants to their own internships.
This package assumes deployment under /a/. Back up files and database before updating.
