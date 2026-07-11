<?php
date_default_timezone_set('Asia/Kolkata');

require 'config.php';

header('Content-Type: application/json');

if (isset($_POST['action']) && $_POST['action'] == 'save_project_consultancy') {
    $schemeName = trim($_POST['schemeName']) ?? '';
    $principalInvestigatorName = trim($_POST['principalInvestigatorName']) ?? '';
    $department = trim($_POST['department']) ?? '';
    $coInvestigators = trim($_POST['coInvestigators']) ?? '';
    $coInstitutions = trim($_POST['coInstitutions']) ?? '';
    $fundingAgency = trim($_POST['fundingAgency']) ?? '';
    $fundingType = trim($_POST['fundingType']) ?? '';
    $awardYear = trim($_POST['awardYear']) ?? '';
    $fundsProvided = trim($_POST['fundsProvided']) ?? '';
    $projectDuration = trim($_POST['projectDuration']) ?? '';
    $projectStatus = trim($_POST['projectStatus']) ?? '';
    $newFileName = '';

    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($schemeName) || $schemeName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Scheme Name.']);
        exit;
    } else if (empty($principalInvestigatorName) || $principalInvestigatorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Principal Investigator Name.']);
        exit;
    } else if (empty($department) || $department === '') {
        echo json_encode(['success' => false, 'message' => 'Select University Department.']);
        exit;
    } else if (empty($coInvestigators) || $coInvestigators === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Investigators.']);
        exit;
    } else if (empty($coInstitutions) || $coInstitutions === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Institutions.']);
        exit;
    } else if (empty($fundingAgency) || $fundingAgency === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funding Agency.']);
        exit;
    } else if (empty($fundingType) || $fundingType === '') {
        echo json_encode(['success' => false, 'message' => 'Select Funding Type.']);
        exit;
    } else if (empty($awardYear) || $awardYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Year of Award.']);
        exit;
        // } else if ($awardYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Award Year must be less than the Current Year.']);
        //     exit;
    } else if (empty($fundsProvided) || $fundsProvided === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funds Provided.']);
        exit;
    } else if (empty($projectDuration) || $projectDuration === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Project Duration.']);
        exit;
    } else if (empty($projectStatus) || $projectStatus === '') {
        echo json_encode(['success' => false, 'message' => 'Select Project Status.']);
        exit;
    } else {
        if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Please upload file.'
            ]);
            exit;
        }

        $file = $_FILES['fileUploadInput'];

        // Check upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {

            if (
                $file['error'] == UPLOAD_ERR_INI_SIZE ||
                $file['error'] == UPLOAD_ERR_FORM_SIZE
            ) {
                echo json_encode([
                    'success' => false,
                    'status' => 'error',
                    'message' => 'File size must be less than 1MB.'
                ]);
                exit;
            }

            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'File upload failed. Error Code: ' . $file['error']
            ]);
            exit;
        }


        $file = $_FILES['fileUploadInput'];
        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];

        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExt)) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Only JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX  files are allowed.',
            ]);
            exit;
        }

        if ($fileSize > 1048576) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'File size must be less than 1MB.',
            ]);
            exit;
        }

        // $allowedMime = [
        //     'image/jpeg',
        //     'image/jpg',
        //     'image/png',
        //     'application/pdf'
        // ];

        $fileMime = mime_content_type($fileTmp);

        // if (!in_array($fileMime, $allowedMime)) {
        //     echo json_encode([
        //         'success' => false,
        //         'status' => 'error',
        //         'message' => 'Invalid file type.',
        //     ]);
        //     exit;
        // }

        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

        // $uploadPath = __DIR__ . "/uploads/project_consultancy/";

        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }

        // move_uploaded_file($fileTmp, $uploadPath . $newFileName);
        try {
            $stmt = $mysqli->prepare(
                "INSERT INTO project_consultancy (
                    scheme_project_name,
                    principal_investigator,
                    university_department,
                    co_investigators,
                    co_institutions,
                    funding_agency,
                    agency_type,
                    award_year,
                    funds_lakhs,
                    project_duration,
                    project_status,
                    upload_file,
                    created_at,
                    updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssssssdsssss",
                $schemeName,
                $principalInvestigatorName,
                $department,
                $coInvestigators,
                $coInstitutions,
                $fundingAgency,
                $fundingType,
                $awardYear,
                $fundsProvided,
                $projectDuration,
                $projectStatus,
                $newFileName,
                $createdAt,
                $updatedAt
            );
            if ($stmt->execute()) {
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    __DIR__ . "/uploads/project_consultancy/" . $newFileName
                );

                echo json_encode(['success' => true, 'message' => 'Project consultancy saved successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => $stmt->error]);
            }
            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'save_publication_journal') {
    $paperName = trim($_POST['paperName']) ?? '';
    $authorName = trim($_POST['authorName']) ?? '';
    $department = trim($_POST['department']) ?? '';
    $journalName = trim($_POST['journalName']) ?? '';
    $publicationYear = trim($_POST['publicationYear']) ?? '';
    $issnNo = trim($_POST['issnNo']) ?? '';
    $volumeNo = trim($_POST['volumeNo']) ?? '';
    $issueNo = trim($_POST['issueNo']) ?? '';
    $pageFrom = trim($_POST['pageFrom']) ?? '';
    $pageTo = trim($_POST['pageTo']) ?? '';
    $orchidId = trim($_POST['orchidId']) ?? '';
    $type = trim($_POST['type']) ?? '';
    $index = trim($_POST['index']) ?? '';
    $websiteLink = trim($_POST['websiteLink']) ?? '';
    $articleLink = trim($_POST['articleLink']) ?? '';
    $newFileName = '';

    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($paperName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Paper Title.'
        ]);
        exit;
    } else if (empty($authorName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Author Name.'
        ]);
        exit;
    } else if (empty($department)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Department.'
        ]);
        exit;
    } else if (empty($journalName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Journal Name.'
        ]);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Publication Year.'
        ]);
        exit;
    } else if (!preg_match('/^\d{4}$/', $publicationYear)) {
        echo json_encode([
            'success' => false,
            'message' => 'Publication Year must be a valid 4-digit year.'
        ]);
        exit;
        // } else if ($publicationYear > date('Y')) {
        //     echo json_encode([
        //         'success' => false,
        //         'message' => 'Publication Year must be less than the current year.'
        //     ]);
        //     exit;
    } else if (empty($issnNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter ISSN Number.'
        ]);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Volume Number.'
        ]);
        exit;
    } else if (empty($issueNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Issue Number.'
        ]);
        exit;
    } else if (empty($pageFrom)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Starting Page Number.'
        ]);
        exit;
    } else if (empty($pageTo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Ending Page Number.'
        ]);
        exit;
    } else if (!is_numeric($pageFrom) || !is_numeric($pageTo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Page numbers must be numeric.'
        ]);
        exit;
    } else if ($pageFrom > $pageTo) {
        echo json_encode([
            'success' => false,
            'message' => 'Page From cannot be greater than Page To.'
        ]);
        exit;
    } else if (empty($orchidId)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter ORCID ID.'
        ]);
        exit;
    } else if (empty($type)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Publication Type.'
        ]);
        exit;
    } else if (empty($index)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Journal Index.'
        ]);
        exit;
    } else if (empty($websiteLink) || $websiteLink === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Website Link.'
        ]);
        exit;
    } else if (!empty($websiteLink) && !filter_var($websiteLink, FILTER_VALIDATE_URL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter a valid Journal Website Link.'
        ]);
        exit;
    } else if (empty($articleLink) || $articleLink === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Article Link.'
        ]);
        exit;
    } else if (!empty($articleLink) && !filter_var($articleLink, FILTER_VALIDATE_URL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter a valid Article Link.'
        ]);
        exit;
    } else {
        if (!isset($_FILES['uploadECopy']) || $_FILES['uploadECopy']['error'] == UPLOAD_ERR_NO_FILE) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Please upload e-copy.'
            ]);
            exit;
        }

        $eCopy = $_FILES['uploadECopy'];

        // Check upload errors
        if ($eCopy['error'] !== UPLOAD_ERR_OK) {

            if (
                $eCopy['error'] == UPLOAD_ERR_INI_SIZE ||
                $eCopy['error'] == UPLOAD_ERR_FORM_SIZE
            ) {
                echo json_encode([
                    'success' => false,
                    'status' => 'error',
                    'message' => 'Upload e-copy size must be less than 1MB.'
                ]);
                exit;
            }

            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'E-copy upload failed. Error Code: ' . $eCopy['error']
            ]);
            exit;
        }

        $eCopyName = $eCopy['name'];
        $eCopyTmp = $eCopy['tmp_name'];
        $eCopySize = $eCopy['size'];

        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $eCopyExt = strtolower(pathinfo($eCopyName, PATHINFO_EXTENSION));

        if (!in_array($eCopyExt, $allowedExt)) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Only JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX files are allowed for e-copy.',
            ]);
            exit;
        }

        if ($eCopySize > 1048576) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'eCopy size must be less than 1MB.',
            ]);
            exit;
        }

        // $allowedMime = [
        //     'image/jpeg',
        //     'image/jpg',
        //     'image/png',
        //     'application/pdf'
        // ];

        $eCopyMime = mime_content_type($eCopyTmp);

        // if (!in_array($eCopyMime, $allowedMime)) {
        //     echo json_encode([
        //         'success' => false,
        //         'status' => 'error',
        //         'message' => 'Invalid eCopy type.',
        //     ]);
        //     exit;
        // }

        $neweCopyName = '';
        $neweCopyName = 'eCopy_' . time() . '_' . rand(1000, 9999) . '.' . $eCopyExt;
        // $uploadECopyPath = __DIR__ . "/uploads/publication_journal/e-copy/";

        // if (!is_dir($uploadECopyPath)) {
        //     mkdir($uploadECopyPath, 0777, true);
        // }

        // move_uploaded_file($eCopyTmp, $uploadECopyPath . $neweCopyName);

        if (!isset($_FILES['uploadFile']) || $_FILES['uploadFile']['error'] == UPLOAD_ERR_NO_FILE) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Please upload file.'
            ]);
            exit;
        }

        $file = $_FILES['uploadFile'];

        // Check upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {

            if (
                $file['error'] == UPLOAD_ERR_INI_SIZE ||
                $file['error'] == UPLOAD_ERR_FORM_SIZE
            ) {
                echo json_encode([
                    'success' => false,
                    'status' => 'error',
                    'message' => 'File size must be less than 1MB.'
                ]);
                exit;
            }

            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'File upload failed. Error Code: ' . $file['error']
            ]);
            exit;
        }


        // $file = $_FILES['uploadFile'];
        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];

        // $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExt)) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'Only JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX files are allowed.',
            ]);
            exit;
        }

        if ($fileSize > 1048576) {
            echo json_encode([
                'success' => false,
                'status' => 'error',
                'message' => 'File size must be less than 1MB.',
            ]);
            exit;
        }

        // $allowedMime = [
        //     'image/jpeg',
        //     'image/jpg',
        //     'image/png',
        //     'application/pdf'
        // ];

        $fileMime = mime_content_type($fileTmp);

        // if (!in_array($fileMime, $allowedMime)) {
        //     echo json_encode([
        //         'success' => false,
        //         'status' => 'error',
        //         'message' => 'Invalid file type.',
        //     ]);
        //     exit;
        // }

        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // $uploadPath = __DIR__ . "/uploads/publication_journal/";

        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }

        // move_uploaded_file($fileTmp, $uploadPath . $newFileName);
        try {
            $stmt = $mysqli->prepare(
                "INSERT INTO journal_publications (
                    paper_title,
                    author_name,
                    department,
                    journal_name,
                    publication_year,
                    issn_no,
                    vol_no,
                    issue_no,
                    page_from,
                    page_to,
                    orchid_id,
                    publication_type,
                    journal_index,
                    print_copy,
                    journal_website_link,
                    article_link,
                    upload_file,
                    created_at,
                    updated_at
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )"
            );
            $stmt->bind_param(
                "sssssssssssssssssss",
                $paperName,
                $authorName,
                $department,
                $journalName,
                $publicationYear,
                $issnNo,
                $volumeNo,
                $issueNo,
                $pageFrom,
                $pageTo,
                $orchidId,
                $type,
                $index,
                $neweCopyName,
                $websiteLink,
                $articleLink,
                $newFileName,
                $createdAt,
                $updatedAt
            );
            if ($stmt->execute()) {
                move_uploaded_file(
                    $_FILES['uploadECopy']['tmp_name'],
                    __DIR__ . "/uploads/publication_journal/e-copy/" . $neweCopyName
                );

                move_uploaded_file(
                    $_FILES['uploadFile']['tmp_name'],
                    __DIR__ . "/uploads/publication_journal/" . $newFileName
                );

                echo json_encode([
                    'success' => true,
                    'message' => 'Journal publication saved successfully.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => $stmt->error
                ]);
            }
            $stmt->close();
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ]);
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'save_publication_book') {
    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $bookName = trim($_POST['bookName'] ?? '');
    $chapterName = trim($_POST['chapterName'] ?? '');
    $proceedingName = trim($_POST['proceedingName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($authorName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Author Name.']);
        exit;
    } else if (empty($coAuthorsName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Select Category.']);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
        // } else if ($publicationYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Publication Year must be less than the current year.']);
        //     exit;
    } else if (empty($isbnNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN Number.']);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($version)) {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation)) {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher)) {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt)) {
            echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG, PDF, DOC, DOCX, XLS and XLSX files are allowed.']);
            exit;
        }
        if ($file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'File size must be less than 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/book_publications/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO book_publications (
            author_name, 
            co_authors, 
            category, 
            book_title, 
            chapter_title, 
            conference_proceedings_title, 
            publication_year, 
            isbn, 
            volume_no, 
            version, 
            same_affiliating_institution, 
            publisher_name, 
            publisher_address, 
            referred_link, 
            upload_file, 
            created_at, 
            updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )"
    );
    $stmt->bind_param(
        "sssssssssssssssss",
        $authorName,
        $coAuthorsName,
        $category,
        $bookName,
        $chapterName,
        $proceedingName,
        $publicationYear,
        $isbnNo,
        $volumeNo,
        $version,
        $sameAffiliation,
        $publisherName,
        $addressOfPublisher,
        $referredLink,
        $newFileName,
        $createdAt,
        $updatedAt
    );

    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/book_publications/" . $newFileName
        );

        echo json_encode(['success' => true, 'message' => 'Book publication saved successfully.']);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_conference_proceedings') {
    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $conferenceName = trim($_POST['conferenceName'] ?? '');
    $startDate = trim($_POST['startDate'] ?? '');
    $endDate = trim($_POST['endDate'] ?? '');
    $proceedingName = trim($_POST['proceedingName'] ?? '');
    $chapterName = trim($_POST['chapterName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $issueNo = trim($_POST['issueNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($authorName) || $authorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Author Name.']);
        exit;
    } else if (empty($coAuthorsName) || $coAuthorsName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($category) || $category === '') {
        echo json_encode(['success' => false, 'message' => 'Select Category.']);
        exit;
    } else if (empty($conferenceName) || $conferenceName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Conference Title.']);
        exit;
    } else if (empty($startDate) || $startDate === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Start Date.']);
        exit;
    } else if (empty($endDate) || $endDate === '') {
        echo json_encode(['success' => false, 'message' => 'Enter End Date.']);
        exit;
    } else if ($startDate > $endDate) {
        echo json_encode(['success' => false, 'message' => 'Start Date must be less than the End Date.']);
        exit;
    } else if (empty($proceedingName) || $proceedingName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Proceeding Name.']);
        exit;
    } else if (empty($chapterName) || $chapterName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Chapter Name.']);
        exit;
    } else if (empty($publicationYear) || $coAuthorsName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
        // } else if ($publicationYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Publication Year must be less than the Current Year.']);
        //     exit;
    } else if (empty($isbnNo) || $isbnNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN/ISSN Number.']);
        exit;
    } else if (empty($volumeNo) || $volumeNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($issueNo) || $issueNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Issue Number.']);
        exit;
    } else if (empty($version) || $version === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation) || $sameAffiliation === '') {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName) || $publisherName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher) || $addressOfPublisher === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/conference_proceedings/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO conference_proceedings (
            author_name, 
            co_authors, 
            category, 
            conference_title, 
            date_from, 
            date_to, 
            proceedings_title, 
            chapter_title, 
            publication_year, 
            isbn_issn, 
            volume_no, 
            issue_no, 
            version, 
            same_affiliating_institution, 
            publisher_name, 
            publisher_address, 
            referred_link, 
            upload_file, 
            created_at, 
            updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )"
    );

    $stmt->bind_param(
        "ssssssssssssssssssss",
        $authorName,
        $coAuthorsName,
        $category,
        $conferenceName,
        $startDate,
        $endDate,
        $proceedingName,
        $chapterName,
        $publicationYear,
        $isbnNo,
        $volumeNo,
        $issueNo,
        $version,
        $sameAffiliation,
        $publisherName,
        $addressOfPublisher,
        $referredLink,
        $newFileName,
        $createdAt,
        $updatedAt
    );

    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/conference_proceedings/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Conference proceedings saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_policy_documents') {
    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $policyBook = trim($_POST['policyBook'] ?? '');
    $instituteName = trim($_POST['instituteName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($authorName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Author/Contributor.']);
        exit;
    } else if (empty($coAuthorsName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($policyBook)) {
        echo json_encode(['success' => false, 'message' => 'Enter Policy Book Title.']);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
        // } else if ($publicationYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Publication Year must be less than the Current Year.']);
        //     exit;
    } else if (empty($isbnNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN.']);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($version)) {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation)) {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher)) {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/policy_documents/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO policy_documents (
            author_contributor, 
            co_authors, 
            policy_book_title, 
            institution_name, 
            publication_year, 
            isbn, 
            volume_no, 
            version, 
            same_affiliating_institution, 
            publisher_name, 
            publisher_address, 
            referred_link, 
            upload_file, 
            created_at, 
            updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )"
    );

    $stmt->bind_param(
        "sssssssssssssss",
        $authorName,
        $coAuthorsName,
        $policyBook,
        $instituteName,
        $publicationYear,
        $isbnNo,
        $volumeNo,
        $version,
        $sameAffiliation,
        $publisherName,
        $addressOfPublisher,
        $referredLink,
        $newFileName,
        $createdAt,
        $updatedAt
    );

    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/policy_documents/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Policy document saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_patent_product') {
    $contributerName = trim($_POST['contributerName'] ?? '');
    $institutionalAffiliation = trim($_POST['institutionalAffiliation'] ?? '');
    $iprType = trim($_POST['iprType'] ?? '');
    $patentNumber = trim($_POST['patentNumber'] ?? '');
    $patentTitle = trim($_POST['patentTitle'] ?? '');
    $patentLocation = trim($_POST['patentLocation'] ?? '');
    $publishYear = trim($_POST['publishYear'] ?? '');
    $appref = trim($_POST['appref'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($contributerName) || $contributerName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Contributor name.']);
        exit;
    } else if (empty($institutionalAffiliation) || $institutionalAffiliation === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Institutional Affiliation.']);
        exit;
    } else if (empty($iprType) || $iprType === '') {
        echo json_encode(['success' => false, 'message' => 'Enter IPR Type.']);
        exit;
    } else if (empty($patentNumber) || $patentNumber === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Number.']);
        exit;
    } else if (empty($patentTitle) || $patentTitle === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Title.']);
        exit;
    } else if (empty($patentLocation) || $patentLocation === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Location.']);
        exit;
    } else if (empty($publishYear) || $publishYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publish Year.']);
        exit;
        // } else if ($publishYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Publish Year must be less than the Current Year.']);
        //     exit;
    } else if (empty($appref) || $appref === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Application Reference.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/patent_ipr/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO patent_ipr (
            contributors, 
            institutional_affiliation, 
            ipr_type, 
            patent_number, 
            patent_title, 
            patent_location, 
            award_publish_year, 
            application_reference, 
            upload_file, 
            created_at, 
            updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )"
    );

    $stmt->bind_param(
        "sssssssssss",
        $contributerName,
        $institutionalAffiliation,
        $iprType,
        $patentNumber,
        $patentTitle,
        $patentLocation,
        $publishYear,
        $appref,
        $newFileName,
        $createdAt,
        $updatedAt
    );

    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/patent_ipr/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Patent/Product/IPR saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_e_contents') {
    $authorName = trim($_POST['authorName'] ?? '');
    $moduleName = trim($_POST['moduleName'] ?? '');
    $publishYear = trim($_POST['publishYear'] ?? '');
    $learningLevel = trim($_POST['learningLevel'] ?? '');
    $courseName = trim($_POST['courseName'] ?? '');
    $courseCode = trim($_POST['courseCode'] ?? '');
    $contentType = trim($_POST['contentType'] ?? '');
    $language = trim($_POST['language'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $fundingDetails = trim($_POST['fundingDetails'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($authorName) || $authorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Author name.']);
        exit;
    }

    if (empty($moduleName) || $moduleName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Module name.']);
        exit;
    }

    if (empty($publishYear) || $publishYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publish Year.']);
        exit;
    }

    if (empty($learningLevel) || $learningLevel === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Level of Learning.']);
        exit;
    }

    if (empty($courseName) || $courseName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course name.']);
        exit;
    }

    if (empty($courseCode) || $courseCode === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course code.']);
        exit;
    }

    if (empty($contentType) || $contentType === '') {
        echo json_encode(['success' => false, 'message' => 'Select Type of Content.']);
        exit;
    }

    if (empty($language) || $language === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Language of Instruction.']);
        exit;
    }

    if (empty($duration) || $duration === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course duration.']);
        exit;
    }

    if (empty($platform) || $platform === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Platform.']);
        exit;
    }

    if (empty($fundingDetails) || $fundingDetails === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funding Details.']);
        exit;
    }

    if (empty($link) || $link === '') {
        echo json_encode(['success' => false, 'message' => 'Please Provide Link.']);
        exit;
    }

    if (!empty($link) && !filter_var($link, FILTER_VALIDATE_URL)) {
        echo json_encode(['success' => false, 'message' => 'Enter Valid Link.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        $uploadPath = __DIR__ . "/uploads/e_contents/";
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO e_contents (
            author_name, 
            module_name, 
            year, 
            learning_level, 
            course_subject_name, 
            course_code, 
            content_type, 
            instruction_language, 
            duration, 
            platform_name, 
            funding_grant_details, 
            content_link, 
            upload_file, 
            created_at, 
            updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )"
    );

    $stmt->bind_param(
        "sssssssssssssss",
        $authorName,
        $moduleName,
        $publishYear,
        $learningLevel,
        $courseName,
        $courseCode,
        $contentType,
        $language,
        $duration,
        $platform,
        $fundingDetails,
        $link,
        $newFileName,
        $createdAt,
        $updatedAt
    );

    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/e_contents/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'E-content saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_awards') {
    $dateOfReceipt = trim($_POST['dateOfReceipt'] ?? '');
    $awardTitle = trim($_POST['awardTitle'] ?? '');
    $innovationTitle = trim($_POST['innovationTitle'] ?? '');
    $awardeeName = trim($_POST['awardeeName'] ?? '');
    $awardeeCategory = trim($_POST['awardeeCategory'] ?? '');
    $agencyDetails = trim($_POST['agencyDetails'] ?? '');
    $organizationType = trim($_POST['organizationType'] ?? '');
    $awardLevel = trim($_POST['awardLevel'] ?? '');
    $awardCategory = trim($_POST['awardCategory'] ?? '');
    $cashReward = trim($_POST['cashReward'] ?? '');
    $webLink = trim($_POST['webLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($dateOfReceipt) || empty($awardTitle) || empty($innovationTitle) || empty($awardeeName) || empty($awardeeCategory) || empty($agencyDetails)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload Certificate.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Certificate upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/awards_recognitions/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare("INSERT INTO awards_recognitions (receipt_date, award_title, innovation_title, awardee_name, awardee_category, awarding_agency, organization_type, award_level, award_category, monetary_prize, official_link, certificate_file, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssss", $dateOfReceipt, $awardTitle, $innovationTitle, $awardeeName, $awardeeCategory, $agencyDetails, $organizationType, $awardLevel, $awardCategory, $cashReward, $webLink, $newFileName, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/awards_recognitions/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Award recognition saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_fellowship') {
    $teacherName = trim($_POST['teacherName'] ?? '');
    $awardName = trim($_POST['awardName'] ?? '');
    $awardYear = trim($_POST['awardYear'] ?? '');
    $awardingAgency = trim($_POST['awardingAgency'] ?? '');
    $financialSupport = trim($_POST['financialSupport'] ?? '');
    $fundingAgency = trim($_POST['fundingAgency'] ?? '');
    $grantNumber = trim($_POST['grantNumber'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($teacherName) || empty($awardName) || empty($awardYear) || empty($awardingAgency) || empty($financialSupport) || empty($fundingAgency) || empty($grantNumber)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/fellowship_support/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare("INSERT INTO fellowship_support (teacher_name, fellowship_name, award_year, awarding_agency, research_grant, funding_agency_name, sanction_order_no, upload_file, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $teacherName, $awardName, $awardYear, $awardingAgency, $financialSupport, $fundingAgency, $grantNumber, $newFileName, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/fellowship_support/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Fellowship Financial support saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_research_fellows') {
    $researchFellowName = trim($_POST['researchFellowName'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $enrollmentYear = trim($_POST['enrollmentYear'] ?? '');
    $fellowshipDuration = trim($_POST['fellowshipDuration'] ?? '');
    $fellowshipType = trim($_POST['fellowshipType'] ?? '');
    $grantingAgency = trim($_POST['grantingAgency'] ?? '');
    $qualifyingExam = trim($_POST['qualifyingExam'] ?? '');
    $qualifyingYear = trim($_POST['qualifyingYear'] ?? '');
    $presentStatus = trim($_POST['presentStatus'] ?? '');
    $urlLink = trim($_POST['urlLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($researchFellowName) || empty($department) || empty($enrollmentYear) || empty($fellowshipDuration) || empty($fellowshipType) || empty($grantingAgency) || empty($presentStatus)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload file.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/research_fellows/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare("INSERT INTO research_fellows (research_fellow_name, department, enrolment_year, fellowship_duration, fellowship_type, granting_agency, qualifying_exam, qualifying_year, present_status, url_link, upload_file, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssss", $researchFellowName, $department, $enrollmentYear, $fellowshipDuration, $fellowshipType, $grantingAgency, $qualifyingExam, $qualifyingYear, $presentStatus, $urlLink, $newFileName, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/research_fellows/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Research fellow saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_workshop') {
    $eventId = trim($_POST['eventId'] ?? '');
    $eventYear = trim($_POST['eventYear'] ?? '');
    $eventType = trim($_POST['eventType'] ?? '');
    $eventOrganizer = trim($_POST['eventOrganizer'] ?? '');
    $eventName = trim($_POST['eventName'] ?? '');
    $participantsNumber = trim($_POST['participantsNumber'] ?? '');
    $eventStartDate = trim($_POST['eventStartDate'] ?? '');
    $eventEndDate = trim($_POST['eventEndDate'] ?? '');
    $eventPlace = trim($_POST['eventPlace'] ?? '');
    $eventMode = trim($_POST['eventMode'] ?? '');
    $fundingAgency = trim($_POST['fundingAgency'] ?? '');
    $totalAmount = trim($_POST['totalAmount'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $programmeFile = '';
    $dataFile = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($eventId) || empty($eventYear) || empty($eventType) || empty($eventOrganizer) || empty($eventName) || empty($participantsNumber)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if ($eventStartDate > $eventEndDate) {
        echo json_encode(['success' => false, 'message' => 'Start date must be less than the End Date.']);
        exit;
    }

    if (empty($eventPlace) || $eventPlace === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Event Place.']);
        exit;
    }

    if (empty($eventMode) || $eventMode === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Event Mode.']);
        exit;
    }

    if (empty($fundingAgency) || $fundingAgency === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funding Agency.']);
        exit;
    }

    if (empty($totalAmount) || $totalAmount === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Amount.']);
        exit;
    }

    if (empty($link) || $link === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Website Link.']);
        exit;
    }

    if (!isset($_FILES['uploadProgramme']) || $_FILES['uploadProgramme']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload Programme.'
        ]);
        exit;
    }

    if (isset($_FILES['uploadProgramme']) && $_FILES['uploadProgramme']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['uploadProgramme'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Programme  upload failed. Error Code: ' . $file['error']]);
            exit;
        }

        if (!in_array($fileExt, ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/workshops/programme/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $programmeFile = 'programme_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $programmeFile);
    }

    if (!isset($_FILES['uploadDataFile']) || $_FILES['uploadDataFile']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload Data File.'
        ]);
        exit;
    }

    if (isset($_FILES['uploadDataFile']) && $_FILES['uploadDataFile']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['uploadDataFile'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        if (!in_array($fileExt, ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/workshops/data/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $dataFile = 'data_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $dataFile);
    }

    $stmt = $mysqli->prepare("INSERT INTO workshops_seminars_conference (event_id, event_year, event_type, event_organizer, event_name, participants_no, date_from, date_to, event_place, event_mode, funding_agency, total_amount, activity_report_link, programme_file, data_file, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssssssss", $eventId, $eventYear, $eventType, $eventOrganizer, $eventName, $participantsNumber, $eventStartDate, $eventEndDate, $eventPlace, $eventMode, $fundingAgency, $totalAmount, $link, $programmeFile, $dataFile, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['uploadProgramme']['tmp_name'],
            __DIR__ . "/uploads/workshops/programme/" . $programmeFile
        );

        move_uploaded_file(
            $_FILES['uploadDataFile']['tmp_name'],
            __DIR__ . "/uploads/workshops/data/" . $dataFile
        );

        echo json_encode([
            'success' => true,
            'message' => 'Workshop/Seminar/Conference saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_research_collaborations_mou') {
    $organizationName = trim($_POST['organizationName'] ?? '');
    $signingDate = trim($_POST['signingDate'] ?? '');
    $mouDuration = trim($_POST['mouDuration'] ?? '');
    $mouObjectives = trim($_POST['mouObjectives'] ?? '');
    $mouActivities = trim($_POST['mouActivities'] ?? '');
    $mouStatus = trim($_POST['mouStatus'] ?? '');
    $mouLink = trim($_POST['mouLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($organizationName) || empty($signingDate) || empty($mouDuration) || empty($mouObjectives) || empty($mouActivities) || empty($mouStatus) || empty($mouLink)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload Document.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        if (!in_array($fileExt, ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/research_mou/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare("INSERT INTO research_mou (organisation_name, mou_signing_date, mou_duration, mou_objectives, actual_activities, mou_status, activities_link, upload_file, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $organizationName, $signingDate, $mouDuration, $mouObjectives, $mouActivities, $mouStatus, $mouLink, $newFileName, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/research_mou/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Research collaboration MoU saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] == 'save_research_collaborations_ex') {
    $exchangeId = trim($_POST['exchangeId'] ?? '');
    $academicYear = trim($_POST['academicYear'] ?? '');
    $directions = trim($_POST['directions'] ?? '');
    $flagshipProgramme = trim($_POST['flagshipProgramme'] ?? '');
    $institution = trim($_POST['institution'] ?? '');
    $eventTitle = trim($_POST['eventTitle'] ?? '');
    $noOfStuEx = trim($_POST['noOfStuEx'] ?? '');
    $startDate = trim($_POST['startDate'] ?? '');
    $endDate = trim($_POST['endDate'] ?? '');
    $studentName = trim($_POST['studentName'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $contactInfo = trim($_POST['contactInfo'] ?? '');
    $scholarshipAlloc = trim($_POST['scholarshipAlloc'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($exchangeId) || empty($academicYear) || empty($directions) || empty($flagshipProgramme) || empty($institution) || empty($eventTitle) || empty($noOfStuEx) || empty($startDate) || empty($endDate) || empty($studentName) || empty($department) || empty($contactInfo) || empty($scholarshipAlloc) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if ($startDate > $endDate) {
        echo json_encode(['success' => false, 'message' => 'Start Date must be less than the End Date.']);
        exit;
    }

    if (!isset($_FILES['fileUploadInput']) || $_FILES['fileUploadInput']['error'] == UPLOAD_ERR_NO_FILE) {
        echo json_encode([
            'success' => false,
            'status' => 'error',
            'message' => 'Please upload Document.'
        ]);
        exit;
    }

    if (isset($_FILES['fileUploadInput']) && $_FILES['fileUploadInput']['error'] != UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['fileUploadInput'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'File upload failed. Error Code: ' . $file['error']]);
            exit;
        }
        if (!in_array($fileExt, ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']) || $file['size'] > 1048576) {
            echo json_encode(['success' => false, 'message' => 'Upload JPG, JPEG, PNG, PDF, DOC, DOCX, XLS or XLSX below 1MB.']);
            exit;
        }
        // $uploadPath = __DIR__ . "/uploads/student_exchange/";
        // if (!is_dir($uploadPath)) {
        //     mkdir($uploadPath, 0777, true);
        // }
        $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        // move_uploaded_file($file['tmp_name'], $uploadPath . $newFileName);
    }

    $stmt = $mysqli->prepare("INSERT INTO student_exchange (exchange_id, academic_year, direction, flagship_programme, partner_institution, event_title, students_exchange_no, period_from, period_to, student_name, department, contact_info, learning_agreement_file, scholarship_stipend, exchange_status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssssssss", $exchangeId, $academicYear, $directions, $flagshipProgramme, $institution, $eventTitle, $noOfStuEx, $startDate, $endDate, $studentName, $department, $contactInfo, $newFileName, $scholarshipAlloc, $status, $createdAt, $updatedAt);
    if ($stmt->execute()) {
        move_uploaded_file(
            $_FILES['fileUploadInput']['tmp_name'],
            __DIR__ . "/uploads/student_exchange/" . $newFileName
        );

        echo json_encode([
            'success' => true,
            'message' => 'Student exchange saved successfully.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $stmt->error
        ]);
    }
    $stmt->close();
}


if (isset($_POST['action']) && $_POST['action'] == 'view_project_consultancy') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM project_consultancy WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_project_consultancy') {

    $id = intval($_POST['edit_id']);

    $schemeName = trim($_POST['schemeName']);
    $principalInvestigatorName = trim($_POST['principalInvestigatorName']);
    $department = trim($_POST['department']);
    $coInvestigators = trim($_POST['coInvestigators']);
    $coInstitutions = trim($_POST['coInstitutions']);
    $fundingAgency = trim($_POST['fundingAgency']);
    $fundingType = trim($_POST['fundingType']);
    $awardYear = trim($_POST['awardYear']);
    $fundsProvided = trim($_POST['fundsProvided']);
    $projectDuration = trim($_POST['projectDuration']);
    $projectStatus = trim($_POST['projectStatus']);

    if (empty($schemeName) || $schemeName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Scheme Name.']);
        exit;
    } else if (empty($principalInvestigatorName) || $principalInvestigatorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Principal Investigator Name.']);
        exit;
    } else if (empty($department) || $department === '') {
        echo json_encode(['success' => false, 'message' => 'Select University Department.']);
        exit;
    } else if (empty($coInvestigators) || $coInvestigators === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Investigators.']);
        exit;
    } else if (empty($coInstitutions) || $coInstitutions === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Institutions.']);
        exit;
    } else if (empty($fundingAgency) || $fundingAgency === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funding Agency.']);
        exit;
    } else if (empty($fundingType) || $fundingType === '') {
        echo json_encode(['success' => false, 'message' => 'Select Funding Type.']);
        exit;
    } else if (empty($awardYear) || $awardYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Year of Award.']);
        exit;
        // } else if ($awardYear > date('Y')) {
        //     echo json_encode(['success' => false, 'message' => 'Award Year must be less than the Current Year.']);
        //     exit;
    } else if (empty($fundsProvided) || $fundsProvided === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funds Provided.']);
        exit;
    } else if (empty($projectDuration) || $projectDuration === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Project Duration.']);
        exit;
    } else if (empty($projectStatus) || $projectStatus === '') {
        echo json_encode(['success' => false, 'message' => 'Select Project Status.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM project_consultancy WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/project_consultancy/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE project_consultancy SET
            scheme_project_name = ?,
            principal_investigator = ?,
            university_department = ?,
            co_investigators = ?,
            co_institutions = ?,
            funding_agency = ?,
            agency_type = ?,
            award_year = ?,
            funds_lakhs = ?,
            project_duration = ?,
            project_status = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssdssssi",
            $schemeName,
            $principalInvestigatorName,
            $department,
            $coInvestigators,
            $coInstitutions,
            $fundingAgency,
            $fundingType,
            $awardYear,
            $fundsProvided,
            $projectDuration,
            $projectStatus,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {

            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {

            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_project_consultancy') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM project_consultancy WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_publication_journal') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM journal_publications WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_publication_journal') {

    $id = intval($_POST['edit_id']);

    $paperName = trim($_POST['paperName']) ?? '';
    $authorName = trim($_POST['authorName']) ?? '';
    $department = trim($_POST['department']) ?? '';
    $journalName = trim($_POST['journalName']) ?? '';
    $publicationYear = trim($_POST['publicationYear']) ?? '';
    $issnNo = trim($_POST['issnNo']) ?? '';
    $volumeNo = trim($_POST['volumeNo']) ?? '';
    $issueNo = trim($_POST['issueNo']) ?? '';
    $pageFrom = trim($_POST['pageFrom']) ?? '';
    $pageTo = trim($_POST['pageTo']) ?? '';
    $orchidId = trim($_POST['orchidId']) ?? '';
    $type = trim($_POST['type']) ?? '';
    $index = trim($_POST['index']) ?? '';
    $websiteLink = trim($_POST['websiteLink']) ?? '';
    $articleLink = trim($_POST['articleLink']) ?? '';

    if (empty($paperName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Paper Title.'
        ]);
        exit;
    } else if (empty($authorName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Author Name.'
        ]);
        exit;
    } else if (empty($department)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Department.'
        ]);
        exit;
    } else if (empty($journalName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Journal Name.'
        ]);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Publication Year.'
        ]);
        exit;
    } else if (!preg_match('/^\d{4}$/', $publicationYear)) {
        echo json_encode([
            'success' => false,
            'message' => 'Publication Year must be a valid 4-digit year.'
        ]);
        exit;
    } else if (empty($issnNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter ISSN Number.'
        ]);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Volume Number.'
        ]);
        exit;
    } else if (empty($issueNo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Issue Number.'
        ]);
        exit;
    } else if (empty($pageFrom)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Starting Page Number.'
        ]);
        exit;
    } else if (empty($pageTo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Ending Page Number.'
        ]);
        exit;
    } else if (!is_numeric($pageFrom) || !is_numeric($pageTo)) {
        echo json_encode([
            'success' => false,
            'message' => 'Page numbers must be numeric.'
        ]);
        exit;
    } else if ($pageFrom > $pageTo) {
        echo json_encode([
            'success' => false,
            'message' => 'Page From cannot be greater than Page To.'
        ]);
        exit;
    } else if (empty($orchidId)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter ORCID ID.'
        ]);
        exit;
    } else if (empty($type)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Publication Type.'
        ]);
        exit;
    } else if (empty($index)) {
        echo json_encode([
            'success' => false,
            'message' => 'Select Journal Index.'
        ]);
        exit;
    } else if (empty($websiteLink) || $websiteLink === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Website Link.'
        ]);
        exit;
    } else if (!empty($websiteLink) && !filter_var($websiteLink, FILTER_VALIDATE_URL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter a valid Journal Website Link.'
        ]);
        exit;
    } else if (empty($articleLink) || $articleLink === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Enter Article Link.'
        ]);
        exit;
    } else if (!empty($articleLink) && !filter_var($articleLink, FILTER_VALIDATE_URL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Enter a valid Article Link.'
        ]);
        exit;
    } else {
        // Get existing print copy from database
        $oldPrintCopy = '';

        $printCopyQuery = $mysqli->prepare("SELECT print_copy FROM journal_publications WHERE id = ?");
        $printCopyQuery->bind_param("i", $id);
        $printCopyQuery->execute();
        $printCopyResult = $printCopyQuery->get_result();

        if ($printCopyResult->num_rows > 0) {
            $printCopyRow = $printCopyResult->fetch_assoc();
            $oldPrintCopy = $printCopyRow['print_copy'];
        }

        $uploadPrintCopy = $oldPrintCopy;

        // New print copy uploaded
        if (
            isset($_FILES['uploadECopy']) &&
            $_FILES['uploadECopy']['error'] == 0
        ) {

            $uploadECopyDir = "uploads/publication_journal/e-copy/";

            $eCopyExt = strtolower(
                pathinfo($_FILES['uploadECopy']['name'], PATHINFO_EXTENSION)
            );

            $newECopyName = 'eCopy_' . time() . '_' . rand(1000, 9999) . '.' . $eCopyExt;

            if (
                move_uploaded_file(
                    $_FILES['uploadECopy']['tmp_name'],
                    $uploadECopyDir . $newECopyName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldPrintCopy) &&
                    file_exists($uploadECopyDir . $oldPrintCopy)
                ) {
                    unlink($uploadECopyDir . $oldPrintCopy);
                }

                $uploadPrintCopy = $newECopyName;
            }
        }

        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM journal_publications WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['uploadFile']) &&
            $_FILES['uploadFile']['error'] == 0
        ) {

            $uploadDir = "uploads/publication_journal/";

            $fileExt = strtolower(
                pathinfo($_FILES['uploadFile']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['uploadFile']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE journal_publications SET
            paper_title = ?,
            author_name = ?,
            department = ?,
            journal_name = ?,
            publication_year = ?,
            issn_no = ?,
            vol_no = ?,
            issue_no = ?,
            page_from = ?,
            page_to = ?,
            orchid_id = ?,
            publication_type = ?,
            journal_index = ?,
            print_copy = ?,
            journal_website_link = ?,
            article_link = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssssssssssi",
            $paperName,
            $authorName,
            $department,
            $journalName,
            $publicationYear,
            $issnNo,
            $volumeNo,
            $issueNo,
            $pageFrom,
            $pageTo,
            $orchidId,
            $type,
            $index,
            $uploadPrintCopy,
            $websiteLink,
            $articleLink,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {

            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {

            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_publication_journal') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM journal_publications WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_publication_book') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM book_publications WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_publication_book') {

    $id = intval($_POST['edit_id']);

    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $bookName = trim($_POST['bookName'] ?? '');
    $chapterName = trim($_POST['chapterName'] ?? '');
    $proceedingName = trim($_POST['proceedingName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');

    if (empty($authorName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Author Name.']);
        exit;
    } else if (empty($coAuthorsName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Select Category.']);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
    } else if (empty($isbnNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN Number.']);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($version)) {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation)) {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher)) {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM book_publications WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/book_publications/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE book_publications SET
            author_name = ?, 
            co_authors = ?, 
            category = ?, 
            book_title = ?, 
            chapter_title = ?, 
            conference_proceedings_title = ?, 
            publication_year = ?, 
            isbn = ?, 
            volume_no = ?, 
            version = ?, 
            same_affiliating_institution = ?, 
            publisher_name = ?, 
            publisher_address = ?, 
            referred_link = ?, 
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssssssssi",
            $authorName,
            $coAuthorsName,
            $category,
            $bookName,
            $chapterName,
            $proceedingName,
            $publicationYear,
            $isbnNo,
            $volumeNo,
            $version,
            $sameAffiliation,
            $publisherName,
            $addressOfPublisher,
            $referredLink,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_publication_book') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM book_publications WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_conference_proceedings') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM conference_proceedings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_conference_proceedings') {

    $id = intval($_POST['edit_id']);

    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $conferenceName = trim($_POST['conferenceName'] ?? '');
    $startDate = trim($_POST['startDate'] ?? '');
    $endDate = trim($_POST['endDate'] ?? '');
    $proceedingName = trim($_POST['proceedingName'] ?? '');
    $chapterName = trim($_POST['chapterName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $issueNo = trim($_POST['issueNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');

    if (empty($authorName) || $authorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Author Name.']);
        exit;
    } else if (empty($coAuthorsName) || $coAuthorsName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($category) || $category === '') {
        echo json_encode(['success' => false, 'message' => 'Select Category.']);
        exit;
    } else if (empty($conferenceName) || $conferenceName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Conference Title.']);
        exit;
    } else if (empty($startDate) || $startDate === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Start Date.']);
        exit;
    } else if (empty($endDate) || $endDate === '') {
        echo json_encode(['success' => false, 'message' => 'Enter End Date.']);
        exit;
    } else if ($startDate > $endDate) {
        echo json_encode(['success' => false, 'message' => 'Start Date must be less than the End Date.']);
        exit;
    } else if (empty($proceedingName) || $proceedingName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Proceeding Name.']);
        exit;
    } else if (empty($chapterName) || $chapterName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Chapter Name.']);
        exit;
    } else if (empty($publicationYear) || $coAuthorsName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
    } else if (empty($isbnNo) || $isbnNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN/ISSN Number.']);
        exit;
    } else if (empty($volumeNo) || $volumeNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($issueNo) || $issueNo === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Issue Number.']);
        exit;
    } else if (empty($version) || $version === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation) || $sameAffiliation === '') {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName) || $publisherName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher) || $addressOfPublisher === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM conference_proceedings WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/conference_proceedings/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE conference_proceedings SET
            author_name = ?, 
            co_authors = ?, 
            category = ?, 
            conference_title = ?, 
            date_from = ?, 
            date_to = ?, 
            proceedings_title = ?, 
            chapter_title = ?, 
            publication_year = ?, 
            isbn_issn = ?, 
            volume_no = ?, 
            issue_no = ?, 
            version = ?, 
            same_affiliating_institution = ?, 
            publisher_name = ?, 
            publisher_address = ?, 
            referred_link = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "sssssssssssssssssssi",
            $authorName,
            $coAuthorsName,
            $category,
            $conferenceName,
            $startDate,
            $endDate,
            $proceedingName,
            $chapterName,
            $publicationYear,
            $isbnNo,
            $volumeNo,
            $issueNo,
            $version,
            $sameAffiliation,
            $publisherName,
            $addressOfPublisher,
            $referredLink,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_conference_proceedings') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM conference_proceedings WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_policy_documents') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM policy_documents WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_policy_documents') {

    $id = intval($_POST['edit_id']);

    $authorName = trim($_POST['authorName'] ?? '');
    $coAuthorsName = trim($_POST['coAuthorsName'] ?? '');
    $policyBook = trim($_POST['policyBook'] ?? '');
    $instituteName = trim($_POST['instituteName'] ?? '');
    $publicationYear = trim($_POST['publicationYear'] ?? '');
    $isbnNo = trim($_POST['isbnNo'] ?? '');
    $volumeNo = trim($_POST['volumeNo'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $sameAffiliation = trim($_POST['sameAffiliation'] ?? '');
    $publisherName = trim($_POST['publisherName'] ?? '');
    $addressOfPublisher = trim($_POST['addressOfPublisher'] ?? '');
    $referredLink = trim($_POST['referredLink'] ?? '');
    $newFileName = '';
    $createdAt = date('Y-m-d H:i:s');
    $updatedAt = date('Y-m-d H:i:s');

    if (empty($authorName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Author/Contributor.']);
        exit;
    } else if (empty($coAuthorsName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Co-Authors Name.']);
        exit;
    } else if (empty($policyBook)) {
        echo json_encode(['success' => false, 'message' => 'Enter Policy Book Title.']);
        exit;
    } else if (empty($publicationYear)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publication Year.']);
        exit;
    } else if (empty($isbnNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter ISBN.']);
        exit;
    } else if (empty($volumeNo)) {
        echo json_encode(['success' => false, 'message' => 'Enter Volume Number.']);
        exit;
    } else if (empty($version)) {
        echo json_encode(['success' => false, 'message' => 'Enter Version.']);
        exit;
    } else if (empty($sameAffiliation)) {
        echo json_encode(['success' => false, 'message' => 'Select Affiliating Institution.']);
        exit;
    } else if (empty($publisherName)) {
        echo json_encode(['success' => false, 'message' => 'Enter Publisher Name.']);
        exit;
    } else if (empty($addressOfPublisher)) {
        echo json_encode(['success' => false, 'message' => 'Enter Address of Publisher.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM policy_documents WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/policy_documents/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE policy_documents SET
            author_contributor = ?, 
            co_authors = ?, 
            policy_book_title = ?, 
            institution_name = ?, 
            publication_year = ?, 
            isbn = ?, 
            volume_no = ?, 
            version = ?, 
            same_affiliating_institution = ?, 
            publisher_name = ?, 
            publisher_address = ?, 
            referred_link = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssssssi",
            $authorName,
            $coAuthorsName,
            $policyBook,
            $instituteName,
            $publicationYear,
            $isbnNo,
            $volumeNo,
            $version,
            $sameAffiliation,
            $publisherName,
            $addressOfPublisher,
            $referredLink,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_policy_documents') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM policy_documents WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_patent_product') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM patent_ipr WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_patent_product') {

    $id = intval($_POST['edit_id']);

    $contributerName = trim($_POST['contributerName'] ?? '');
    $institutionalAffiliation = trim($_POST['institutionalAffiliation'] ?? '');
    $iprType = trim($_POST['iprType'] ?? '');
    $patentNumber = trim($_POST['patentNumber'] ?? '');
    $patentTitle = trim($_POST['patentTitle'] ?? '');
    $patentLocation = trim($_POST['patentLocation'] ?? '');
    $publishYear = trim($_POST['publishYear'] ?? '');
    $appref = trim($_POST['appref'] ?? '');

    if (empty($contributerName) || $contributerName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Contributor name.']);
        exit;
    } else if (empty($institutionalAffiliation) || $institutionalAffiliation === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Institutional Affiliation.']);
        exit;
    } else if (empty($iprType) || $iprType === '') {
        echo json_encode(['success' => false, 'message' => 'Enter IPR Type.']);
        exit;
    } else if (empty($patentNumber) || $patentNumber === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Number.']);
        exit;
    } else if (empty($patentTitle) || $patentTitle === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Title.']);
        exit;
    } else if (empty($patentLocation) || $patentLocation === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Patent Location.']);
        exit;
    } else if (empty($publishYear) || $publishYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publish Year.']);
        exit;
    } else if (empty($appref) || $appref === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Application Reference.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM patent_ipr WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/patent_ipr/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE patent_ipr SET
            contributors = ?, 
            institutional_affiliation = ?, 
            ipr_type = ?, 
            patent_number = ?, 
            patent_title = ?, 
            patent_location = ?, 
            award_publish_year = ?, 
            application_reference = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssi",
            $contributerName,
            $institutionalAffiliation,
            $iprType,
            $patentNumber,
            $patentTitle,
            $patentLocation,
            $publishYear,
            $appref,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_patent_product') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM patent_ipr WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'view_e_contents') {
    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("SELECT * FROM e_contents WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'data' => $row
    ]);

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_e_contents') {

    $id = intval($_POST['edit_id']);

    $authorName = trim($_POST['authorName'] ?? '');
    $moduleName = trim($_POST['moduleName'] ?? '');
    $publishYear = trim($_POST['publishYear'] ?? '');
    $learningLevel = trim($_POST['learningLevel'] ?? '');
    $courseName = trim($_POST['courseName'] ?? '');
    $courseCode = trim($_POST['courseCode'] ?? '');
    $contentType = trim($_POST['contentType'] ?? '');
    $language = trim($_POST['language'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $fundingDetails = trim($_POST['fundingDetails'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if (empty($authorName) || $authorName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Author name.']);
        exit;
    } else if (empty($moduleName) || $moduleName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Module name.']);
        exit;
    } else if (empty($publishYear) || $publishYear === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Publish Year.']);
        exit;
    } else if (empty($learningLevel) || $learningLevel === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Level of Learning.']);
        exit;
    } else if (empty($courseName) || $courseName === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course name.']);
        exit;
    } else if (empty($courseCode) || $courseCode === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course code.']);
        exit;
    } else if (empty($contentType) || $contentType === '') {
        echo json_encode(['success' => false, 'message' => 'Select Type of Content.']);
        exit;
    } else if (empty($language) || $language === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Language of Instruction.']);
        exit;
    } else if (empty($duration) || $duration === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Course duration.']);
        exit;
    } else if (empty($platform) || $platform === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Platform.']);
        exit;
    } else if (empty($fundingDetails) || $fundingDetails === '') {
        echo json_encode(['success' => false, 'message' => 'Enter Funding Details.']);
        exit;
    } else if (empty($link) || $link === '') {
        echo json_encode(['success' => false, 'message' => 'Please Provide Link.']);
        exit;
    } else if (!empty($link) && !filter_var($link, FILTER_VALIDATE_URL)) {
        echo json_encode(['success' => false, 'message' => 'Enter Valid Link.']);
        exit;
    } else {
        // Get existing file from database
        $oldFile = '';

        $fileQuery = $mysqli->prepare("SELECT upload_file FROM e_contents WHERE id = ?");
        $fileQuery->bind_param("i", $id);
        $fileQuery->execute();
        $fileResult = $fileQuery->get_result();

        if ($fileResult->num_rows > 0) {
            $fileRow = $fileResult->fetch_assoc();
            $oldFile = $fileRow['upload_file'];
        }

        $uploadFile = $oldFile;

        // New file uploaded
        if (
            isset($_FILES['fileUploadInput']) &&
            $_FILES['fileUploadInput']['error'] == 0
        ) {

            $uploadDir = "uploads/e_contents/";

            $fileExt = strtolower(
                pathinfo($_FILES['fileUploadInput']['name'], PATHINFO_EXTENSION)
            );

            $newFileName = 'file_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;

            if (
                move_uploaded_file(
                    $_FILES['fileUploadInput']['tmp_name'],
                    $uploadDir . $newFileName
                )
            ) {

                // Delete old file
                if (
                    !empty($oldFile) &&
                    file_exists($uploadDir . $oldFile)
                ) {
                    unlink($uploadDir . $oldFile);
                }

                $uploadFile = $newFileName;
            }
        }

        $updatedAt = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare("UPDATE e_contents SET
            author_name = ?, 
            module_name = ?, 
            year = ?, 
            learning_level = ?, 
            course_subject_name = ?, 
            course_code = ?, 
            content_type = ?, 
            instruction_language = ?, 
            duration = ?, 
            platform_name = ?, 
            funding_grant_details = ?, 
            content_link = ?,
            upload_file = ?,
            updated_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssssssi",
            $authorName,
            $moduleName,
            $publishYear,
            $learningLevel,
            $courseName,
            $courseCode,
            $contentType,
            $language,
            $duration,
            $platform,
            $fundingDetails,
            $link,
            $uploadFile,
            $updatedAt,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Record updated successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update record.'
            ]);
        }
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_e_contents') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM e_contents WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_awards') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM awards_recognitions WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_fellowship') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM fellowship_support WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_research_fellows') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM research_fellows WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_workshop') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM workshops_seminars_conference WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_research_collaborations_mou') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM research_mou WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'delete_research_collaborations_ex') {

    $id = intval($_POST['id']);

    $stmt = $mysqli->prepare("DELETE FROM student_exchange WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo json_encode([
            'success' => true,
            'message' => 'Record deleted successfully.'
        ]);
    } else {

        echo json_encode([
            'success' => false,
            'message' => 'Delete failed.'
        ]);
    }

    exit;
}
