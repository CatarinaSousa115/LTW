-- DELETE FROM Review;
-- DELETE FROM Subscription;
-- DELETE FROM SessionCategory;
-- DELETE FROM TutoringSession;
-- DELETE FROM Category;
-- DELETE FROM User;

-- Populate Users
INSERT INTO "User" 
("id", "name", "email", "password", "phone_number", "role", "hours", "bio", "experience", "students", "classes", "photo", "rating") VALUES
(1, 'Alice Johnson', 'alice@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '1234567890', 'tutor', 5,
 'Passionate about helping students unlock their potential.',
 '5+ years teaching high school math and SAT prep.', 12, 30, '1.jpeg', 4.8),

(2, 'Bob Smith', 'bob@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '2345678901', 'tutee', 60,
 'High school senior preparing for engineering entrance exams.', NULL, 0, 0, '2.jpeg', NULL),

(3, 'Clara Lee', 'clara@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '3456789012', 'tutor', 73,
 'Creative and empathetic tutor with a love for science.',
 'Experience tutoring Physics and Chemistry at university level.', 20, 50, '3.jpg', 4.5),

(4, 'David Wu', 'david@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '4567890123', 'tutee', 12,
 'Looking for help to improve writing skills for college applications.', NULL, 0, 0, '4.webp', NULL),

(5, 'Eva Brown', 'eva@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '5678901234', 'tutor', 16,
 'Enthusiastic about coding and mentoring beginners.',
 'Worked as a software mentor for 3 years.', 8, 18, '5.jpg', 4.2),

(6, 'Frank Moore', 'frank@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '6789012345', 'tutor', 180,
 'Veteran developer with a knack for breaking down complex topics.',
 '10 years experience in full-stack development and training.', 50, 200, '6.jpg', 4.9),

(7, 'Grace Kim', 'grace@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '7890123456', 'tutee', 912,
 'College freshman aiming to strengthen calculus foundation.', NULL, 0, 0, '7.jpeg', NULL),

(8, 'Henry Lee', 'henry@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '8901234567', 'tutor', 12,
 'Patient tutor with a background in biology and teaching.',
 'Assisted over 15 students in high school biology.', 6, 14, '8.jpg', 4.0),

(9, 'Isla Green', 'isla@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '9012345678', 'tutee', 1562,
 'Biology major needing guidance in statistics and R.', NULL, 0, 0, '9.jpg', NULL),

(10, 'Jack Miller', 'jack@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '0123456789', 'tutor', 13,
 'Young and dynamic tutor who loves helping peers succeed.',
 'Tutored programming basics to classmates in university.', 5, 11, '10.jpeg', 3.8),

(11, 'Kate Evans', 'kate@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '1029384756', 'tutee', 0,
 'Interested in improving English communication skills.', NULL, 0, 0, '11.jpg', NULL),

(12, 'Leo White', 'leo@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '1928374655', 'tutor', 0,
 'Aspiring tutor eager to share knowledge and grow together.',
 'Recently started tutoring math and English.', 0, 0, '12.jpg', 3.5),

(13, 'Mia Scott', 'mia@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '5647382910', 'tutee', 0,
 'University sophomore struggling with time management and study habits.', NULL, 0, 0, '13.jpg', NULL),

(14, 'Noah Davis', 'noah@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '9988776655', 'tutor', 7,
 'Public speaking coach focused on confidence building.',
 'Led workshops for student leaders across universities.', 3, 6, '14.jpg', 4.7),

(15, 'Olivia Hill', 'olivia@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '8877665544', 'tutee', 103,
 'Business student looking to improve presentation skills.', NULL, 0, 0, '15.jpg', NULL),

(16, 'Paul Young', 'paul@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '7766554433', 'tutor', 421,
 'Data scientist with a strong foundation in mentoring.',
 'Tutored over 100 students in machine learning and Python.', 60, 150, '16.jpg', 4.9),

(17, 'Quinn Lopez', 'quinn@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '6655443322', 'tutee', 87,
 'Computer science major looking for help in algorithms.', NULL, 0, 0, '17.jpg', NULL),

(18, 'Ruby King', 'ruby@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '5544332211', 'tutor', 6,
 'Creative professional passionate about music education.',
 'Taught piano and music theory for 2 years.', 4, 9, '18.jpg', 4.1),

(19, 'Sam Turner', 'sam@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '4433221100', 'tutee', 0,
 'Adult learner returning to education after many years.', NULL, 0, 0, '19.jpg', NULL),

(20, 'Tina Adams', 'tina@example.com', '$2y$10$tcAE/CAGbp3j8fi0HgID/OXV4NjJaRzGt5gGTsNRLASfFG7LBMjl6', '3322110099', 'tutor', 15,
 'Language lover dedicated to helping students learn Spanish.',
 'Tutored Spanish at beginner and intermediate levels.', 7, 17, '20.jpeg', 4.3),

(23, 'Beatriz Silva', 'beatriz.silva@example.com', 'pass123', '915678901', 'student', 0, 'High school student interested in biology.', 'None', 0, 0, 'beatriz.jpg', 0),
(24, 'Miguel Sousa', 'miguel.sousa@example.com', 'pass123', '916789012', 'tutor', 20, 'Chemistry tutor passionate about teaching.', '8 years', 0, 0, 'miguel.jpg', 4.9),
(25, 'Leonor Faria', 'leonor.faria@example.com', 'pass123', '917890123', 'student', 0, '12th grade student looking for math help.', 'None', 0, 0, 'leonor.jpg', 0),
(26, 'André Pinto', 'andre.pinto@example.com', 'pass123', '918901234', 'tutor', 12, 'Electrical engineering graduate tutor.', '4 years', 0, 0, 'andre.jpg', 4.6),
(27, 'Mariana Rocha', 'mariana.rocha@example.com', 'pass123', '919012345', 'student', 0, '10th grade student.', 'None', 0, 0, 'mariana.jpg', 0),
(28, 'Tomás Oliveira', 'tomas.oliveira@example.com', 'pass123', '910123456', 'tutor', 18, 'Experienced tutor in programming and algorithms.', '6 years', 0, 0, 'tomas.jpg', 4.8),
(29, 'Sílvia Teixeira', 'silvia.teixeira@example.com', 'pass123', '911234567', 'student', 0, 'Science student with an interest in physics.', 'None', 0, 0, 'silvia.jpg', 0),
(30, 'Gonçalo Ribeiro', 'goncalo.ribeiro@example.com', 'pass123', '912345679', 'tutor', 14, 'History and philosophy tutor.', '7 years', 0, 0, 'goncalo.jpg', 4.4),
(31, 'Cláudia Nunes', 'claudia.nunes@example.com', 'pass123', '913456780', 'student', 0, 'Humanities student preparing for national exams.', 'None', 0, 0, 'claudia.jpg', 0),
(32, 'Diogo Ferreira', 'diogo.ferreira@example.com', 'pass123', '914567891', 'tutor', 22, 'University professor in mathematics.', '10 years', 0, 0, 'diogo.jpg', 4.9),
(33, 'Matilde Costa', 'matilde.costa@example.com', 'pass123', '915678902', 'student', 0, '12th grade student struggling with chemistry.', 'None', 0, 0, 'matilde.jpg', 0),
(34, 'Bruno Martins', 'bruno.martins@example.com', 'pass123', '916789013', 'tutor', 9, 'Helps students with English difficulties.', '3 years', 0, 0, 'bruno.jpg', 4.2),
(35, 'Inês Duarte', 'ines.duarte@example.com', 'pass123', '917890124', 'student', 0, 'Interested in physics and chemistry tutoring.', 'None', 0, 0, 'ines.jpg', 0),
(36, 'Rui Barbosa', 'rui.barbosa@example.com', 'pass123', '912345678', 'student', 0, 'Computer engineering student.', 'None', 0, 0, 'rui.jpg', 0),
(37, 'Catarina Lopes', 'catarina.lopes@example.com', 'pass123', '913456789', 'tutor', 15, 'Specialist in applied mathematics.', '5 years', 0, 0, 'catarina.jpg', 4.7),
(38, 'João Marques', 'joao.marques@example.com', 'pass123', '914567890', 'tutor', 10, 'Focused on physics and exam preparation.', '3 years', 0, 0, 'joao.jpg', 4.5),
(39, 'João Silva', 'joao.silva@example.com', 'pass123', '914569891', 'student', 0, 'Student interested in computer science.', 'None', 0, 0, 'joao_silva.jpg', 0),
(40, 'João Pereira', 'joao.pereira@example.com', 'pass123', '914567892', 'tutor', 20, 'Experienced tutor in math and physics.', '7 years', 0, 0, 'joao_pereira.jpg', 4.8),
(41, 'Catarina Silva', 'catarina.silva@example.com', 'pass123', '913456781', 'student', 0, 'High school student passionate about chemistry.', 'None', 0, 0, 'catarina_silva.jpg', 0),
(42, 'Catarina Martins', 'catarina.martins@example.com', 'pass123', '913456782', 'tutor', 18, 'Tutor specialized in biology and physics.', '5 years', 0, 0, 'catarina_martins.jpg', 4.6),
(43, 'Miguel Silva', 'miguel.silva@example.com', 'pass123', '916789113', 'student', 0, 'Student preparing for national exams.', 'None', 0, 0, 'miguel_silva.jpg', 0),
(44, 'Miguel Costa', 'miguel.costa@example.com', 'pass123', '916789014', 'tutor', 22, 'Math tutor with over 10 years experience.', '10 years', 0, 0, 'miguel_costa.jpg', 4.9);

-- Populate Categories
INSERT INTO "Category" ("id", "name") VALUES
(1, 'Math'),
(2, 'Physics'),
(3, 'Chemistry'),
(4, 'Biology'),
(5, 'Programming'),
(6, 'Web Development'),
(7, 'Data Science'),
(8, 'Art'),
(9, 'Music'),
(10, 'Photography'),
(11, 'English'),
(12, 'Spanish'),
(13, 'French'),
(14, 'Public Speaking'),
(15, 'Marketing');

-- UserCategory (tutors only)
INSERT INTO "UserCategory" ("user_id", "category_id") VALUES
(1, 1), (1, 5), (1, 14),
(3, 2), (3, 3),
(5, 1), (5, 6),
(6, 5), (6, 7), (6, 11),
(8, 4),
(10, 5), (10, 6),
(12, 1), (12, 2),
(14, 13),
(16, 5), (16, 7), (16, 15),
(18, 9), (18, 14),
(20, 3), (20, 4), (20, 12);

-- Populate Tutoring Sessions
INSERT INTO "TutoringSession" ("id", "title", "description", "user_id", "price", "start_time", "end_time", "photo") VALUES
(1, 'Intro to Algebra', 'This session provides a solid foundation in basic algebraic concepts, including variables, expressions, and solving simple equations. We will walk through real-world examples and step-by-step problem solving. Students will gain confidence in manipulating numbers and understanding how algebra applies to everyday life. Expect interactive whiteboard explanations and practice questions. By the end of the session, you will be able to solve single-variable equations and understand linear relationships. Ideal for middle school students or those looking to reinforce their algebra fundamentals.', 1, 20.0, '2025-04-10 10:00', '2025-04-10 11:00', 'math.jpeg'),
(2, 'Physics 101', 'An engaging introduction to the fundamental principles of physics tailored for high school students. We will cover key topics such as motion, forces, energy, and Newtons Laws. You will learn how to break down physics problems, draw free-body diagrams, and calculate velocity and acceleration. The session emphasizes critical thinking and problem-solving techniques. Visual aids and practical examples will make abstract concepts more tangible. By the end, students will have a stronger grasp of how physics governs the world around them.', 3, 25.0, '2025-04-10 13:00', '2025-04-10 14:00', 'physics.jpg'),
(3, 'Organic Chemistry', 'This session dives into the fascinating world of organic chemistry, focusing on molecular structure and chemical reactions. We will explore functional groups, naming conventions, and reaction mechanisms in depth. Students will work through problems involving SN1, SN2, E1, and E2 reactions. Clear visuals and analogies will help simplify complex ideas. Expect to leave the session with a better understanding of electron movement and molecular stability. Great for high schoolers or first-year college students preparing for exams.', 5, 30.0, '2025-04-11 09:00', '2025-04-11 10:30', 'chemistry.jpg'),
(4, 'Python for Beginners', 'Jump into the world of programming with this beginner-friendly Python session. We will cover the basics like variables, data types, loops, and conditionals. You will write your first scripts and understand how to troubleshoot errors. Live coding exercises and hands-on activities are included to solidify learning. No prior programming experience is required—just curiosity and willingness to learn. By the end, you will have written basic Python code and understand programming logic.', 6, 22.0, '2025-04-12 16:00', '2025-04-12 17:00', 'programming.jpg'),
(5, 'Drawing Basics', 'In this session, students will learn the fundamental techniques of sketching and shading. We will discuss concepts such as line weight, perspective, proportions, and texture. Participants will complete basic exercises to improve hand control and drawing accuracy. You will also learn how to observe like an artist and translate that into your sketches. The session includes guided practice as well as tips on building your own drawing routine. Perfect for anyone starting out or looking to improve foundational drawing skills.', 8, 18.0, '2025-04-13 14:00', '2025-04-13 15:30', 'art.jpg'),
(6, 'Spanish Conversation', 'Build confidence speaking Spanish in everyday scenarios. This session focuses on pronunciation, useful phrases, and practical vocabulary. We will cover greetings, shopping, ordering food, and asking for directions. Interactive role-playing and games will help reinforce your learning. You will also gain cultural insights and tips on how to sound more natural. Best suited for beginner to intermediate learners who want to improve speaking fluency.', 10, 20.0, '2025-04-14 11:00', '2025-04-14 12:00', 'spanish.jpg'),
(7, 'Photography 101', 'Learn how to take stunning photos using any camera—even your phone. This session will cover the basics of composition, lighting, and framing. We will discuss techniques like the rule of thirds, leading lines, and depth of field. You will gain insight into how professional photographers approach a shot. Students will analyze sample images and participate in a short photo assignment. No prior experience needed—just a love of photography and a desire to improve.', 12, 28.0, '2025-04-15 17:00', '2025-04-15 18:30', 'photography.jpeg'),
(8, 'Marketing for Beginners', 'This session offers a comprehensive introduction to digital marketing fundamentals. We will cover SEO, social media strategies, email marketing, and content creation basics. Students will learn how to build a brand presence and reach the right audience. You will also get hands-on with tools like Canva and Mailchimp. The class includes real-life case studies to illustrate successful tactics. Perfect for aspiring entrepreneurs or marketing newbies.', 14, 35.0, '2025-04-16 13:00', '2025-04-16 14:00', 'marketing.jpg'),
(9, 'English Grammar Workshop', 'Sharpen your grammar skills with this interactive workshop. We will review core topics including subject-verb agreement, tenses, sentence structure, and punctuation. The session includes error correction exercises and sentence rewriting activities. Great emphasis is placed on writing clarity and fluency. You will also learn common grammar pitfalls and how to avoid them. Suitable for ESL learners or native speakers who want to polish their writing.', 16, 18.0, '2025-04-17 10:00', '2025-04-17 11:00', 'english.jpeg'),
(10, 'Guitar Basics', 'Pick up your guitar and start playing in this hands-on session for beginners. We will learn how to tune your guitar, play basic chords, and strum common patterns. Students will practice playing simple songs and understand rhythm fundamentals. We will also cover proper hand positioning and techniques to avoid strain. Bring your own guitar and come ready to jam. No experience necessary—just enthusiasm and a willingness to learn!', 18, 24.0, '2025-04-18 15:00', '2025-04-18 16:30', 'music.jpeg'),
(11, 'Advanced Algebra', 'This session is tailored for students who already understand algebra basics and are ready to tackle more advanced concepts. We will focus on quadratic equations, factoring, systems of equations, and graphing functions. Expect to dive deep into polynomial manipulation and word problems. You will learn how to approach complex equations with confidence and precision. We will use visual aids and step-by-step walkthroughs to build intuition. Perfect for students preparing for standardized tests or higher-level math courses.', 1, 25.0, '2025-04-20 10:00', '2025-04-20 11:30', 'math.jpeg'),
(12, 'Creative Writing', 'Ignite your imagination and learn to express yourself through fiction and poetry. This session will help you develop characters, build settings, and write compelling plots. We will analyze popular works and write our own creative pieces through guided exercises. You will get personalized feedback and encouragement in a supportive environment. We will also explore poetic techniques like imagery, metaphor, and rhythm. Ideal for students who love storytelling or want to improve their writing style.', 5, 22.0, '2025-04-21 14:00', '2025-04-21 15:30', 'english.jpeg'),
(13, 'French for Beginners', 'Start your French journey with this beginner-friendly session. You will learn common greetings, everyday vocabulary, and essential grammar. We will practice pronunciation, basic conversation, and sentence construction. Interactive activities will keep the session lively and memorable. You will also get cultural tips to help you better understand the Francophone world. This is the perfect session for travelers or students starting French for the first time.', 10, 26.0, '2025-04-22 12:00', '2025-04-22 13:00', 'french.jpg'),
(14, 'Machine Learning Intro', 'Step into the exciting world of artificial intelligence with this beginner-friendly intro to machine learning. We will explain key concepts like supervised vs. unsupervised learning, regression, and classification using simple examples. No coding background? No problem—we will use visual demonstrations and analogies to make everything clear. You will learn about real-world applications and how companies use ML daily. By the end, you will have a strong conceptual understanding of how machines learn from data. Great for curious minds considering data science or tech careers.', 6, 45.0, '2025-04-23 09:00', '2025-04-23 10:30', 'datascience.jpg'),
(15, 'Excel for Business', 'Unlock the power of Excel in a business context. Learn to use essential functions like VLOOKUP, IF statements, and pivot tables. We will explore spreadsheet formatting, data validation, and shortcuts to boost productivity. You will complete exercises to organize, analyze, and visualize business data. By the end of the session, you will be more efficient and confident in using Excel for work. Ideal for professionals, students, or entrepreneurs.', 12, 20.0, '2025-04-24 16:00', '2025-04-24 17:00', 'programming.jpg'),
(16, 'HTML & CSS', 'Start building websites from scratch with this intro to HTML and CSS. Learn how to structure a webpage with HTML tags and style it using CSS rules. We will walk through building a simple yet modern website layout. Students will learn about responsive design and layout techniques like Flexbox and Grid. This session includes hands-on practice and code-along segments. Perfect for future web developers or hobbyists.', 8, 19.0, '2025-04-25 13:00', '2025-04-25 14:30', 'webdevelopment.jpeg'),
(17, 'Biology 101', 'Discover the building blocks of life in this foundational biology session. We will explore topics like cell structure, DNA, genetics, and the scientific method. Interactive diagrams and models will make complex systems easier to understand. Students will gain a better appreciation for how life functions on a microscopic level. Great preparation for biology exams or coursework. Ideal for middle to high school students beginning their biology journey.', 1, 20.0, '2025-04-26 11:00', '2025-04-26 12:00', 'biology.jpg'),
(18, 'Public Speaking Tips', 'Conquer your fear of speaking in front of an audience with practical strategies. This session covers body language, voice control, and structuring your speech. You will participate in short speaking exercises and receive constructive feedback. Learn how to grab attention and leave a lasting impression. Whether it is for class, work, or a presentation, you will come away more confident. Great for shy students or anyone wanting to improve their communication.', 3, 15.0, '2025-04-27 15:00', '2025-04-27 16:00', 'publicspeaking.jpg'),
(19, 'Jazz Improvisation', 'Learn to express yourself musically with this intro to jazz improvisation. We will explore scales, chord progressions, and rhythmic phrasing. Students will practice improvising over simple backing tracks and learn how to develop musical ideas. No need to be a pro—just a basic understanding of your instrument is required. We will also listen to iconic jazz solos for inspiration. Best suited for saxophonists or other melodic instrumentalists interested in jazz.', 18, 30.0, '2025-04-28 10:00', '2025-04-28 11:00', 'music.jpeg'),
(20, 'Intro to Databases', 'Get started with the basics of databases and SQL. This session covers relational database concepts, data types, and writing simple queries. You will learn how to create tables, insert data, and retrieve it using SELECT statements. Hands-on SQL practice included. We will also discuss best practices in data organization and integrity. Ideal for aspiring developers, analysts, or students in IT.', 6, 22.0, '2025-04-29 10:00', '2025-04-29 11:30', 'programming.jpg'),
(21, 'SAT Math Prep', 'Boost your SAT math score with targeted practice and strategy. We will review key topics like algebra, geometry, and data analysis. You will learn how to break down tricky problems and manage your time. The session includes real SAT-style questions and detailed walkthroughs. We will also discuss test-taking techniques that reduce stress and improve accuracy. Best for students planning to take the SAT within the next 3–6 months.', 14, 25.0, '2025-05-01 10:00', '2025-05-01 11:00', 'math.jpeg'),
(22, 'Basic Chemistry Lab', 'Understand basic lab techniques and safety procedures in this chemistry-focused session. We will simulate common experiments and explain underlying principles like chemical reactions and measurement. Students will learn how to interpret lab data and write clear reports. Virtual lab tools and visuals enhance understanding. Emphasis is placed on accuracy, safety, and scientific thinking. Great for beginners or students starting lab work.', 3, 28.0, '2025-05-02 09:00', '2025-05-02 10:00', 'chemistry.jpg'),
(23, 'Advanced Photoshop', 'Take your photo editing skills to the next level with advanced Photoshop tools. We will explore layer masks, adjustment layers, smart objects, and retouching techniques. Students will work on professional-style edits and learn how to create visually stunning compositions. The session includes shortcuts and tips to speed up workflow. Real-world design examples will be analyzed for inspiration. Ideal for aspiring designers, photographers, and creatives.', 12, 40.0, '2025-05-03 12:00', '2025-05-03 13:30', 'photography.jpeg'),
(24, 'Digital Marketing Tactics', 'Level up your marketing skills with actionable tactics to grow an online presence. We will cover content strategy, SEO optimization, ad targeting, and performance tracking. Learn how to run effective campaigns on platforms like Instagram, Google, and Facebook. The session features case studies and hands-on planning exercises. Great for entrepreneurs or students pursuing marketing careers. Leave with a roadmap for your next campaign.', 14, 38.0, '2025-05-04 14:00', '2025-05-04 15:30', 'marketing.jpg'),
(25, 'JavaScript Crash Course', 'Jumpstart your coding journey with a fast-paced introduction to JavaScript. Learn how to write functions, use variables, and control program flow. Students will build a small interactive webpage to apply concepts. Emphasis is on clarity, hands-on practice, and understanding core principles. You will also be introduced to DOM manipulation and basic debugging. No prior experience needed—just bring your curiosity.', 6, 23.0, '2025-05-05 16:00', '2025-05-05 17:00', 'webdevelopment.jpeg'),
(26, 'Music Theory 101', 'Demystify the language of music with this beginner music theory session. We will cover scales, chords, intervals, rhythm, and key signatures. Students will learn to read basic notation and understand the structure of music. Ear training exercises help connect theory with real sound. You will also analyze simple melodies and harmonies. Ideal for music students, songwriters, or instrumentalists looking to deepen their knowledge.', 18, 27.0, '2025-05-06 11:00', '2025-05-06 12:00', 'music.jpeg'),
(27, 'Conversational French', 'Enhance your ability to speak French in real-life scenarios. We will focus on practical vocabulary, useful phrases, and pronunciation practice. Role-playing and guided dialogues will help build fluency. You will also learn strategies for handling conversations with confidence. Cultural notes are included to deepen your understanding. Best for beginner to intermediate learners seeking to improve verbal communication.', 10, 22.0, '2025-05-07 10:00', '2025-05-07 11:00', 'french.jpg'),
(28, 'Critical Thinking Skills', 'Strengthen your ability to analyze, reason, and make logical decisions. This session includes exercises in identifying assumptions, evaluating evidence, and forming sound arguments. We will discuss common logical fallacies and how to spot them. Students will practice debating and defending viewpoints. These skills are essential for academic success and everyday problem-solving. Great for teens and young adults preparing for college or professional life.', 5, 18.0, '2025-05-08 13:00', '2025-05-08 14:00', 'publicspeaking.jpg'),
(29, 'Data Visualization', 'Learn how to turn data into compelling visual stories. This session introduces tools and techniques for creating clear and engaging charts, graphs, and dashboards. We will cover principles of visual design, color theory, and choosing the right chart for your data. You will create a mini dashboard using real data examples. Ideal for students in business, science, or data analytics. No design experience required—just an interest in telling stories with data.', 6, 35.0, '2025-05-09 09:00', '2025-05-09 10:30', 'datascience.jpg'),
(30, 'Biology Lab Review', 'Review essential biology lab procedures and experiment analysis. We will cover microscopy, dissections, enzyme reactions, and diffusion/osmosis experiments. Students will walk through how to collect, interpret, and report results. Emphasis on understanding scientific processes and drawing conclusions. Ideal for students prepping for AP Biology, lab exams, or school science fairs. This session will sharpen both practical and theoretical lab skills.', 1, 26.0, '2025-05-10 15:00', '2025-05-10 16:30', 'biology.jpg');

-- Sample SessionCategory mappings (5 per session for variety)
INSERT INTO "SessionCategory" ("session_id", "category_id") VALUES
(1, 1), (1, 5),
(2, 2),
(3, 3),
(4, 5), (4, 6),
(5, 8),
(6, 12),
(7, 10),
(8, 15),
(9, 11),
(10, 9),
(11, 1),
(12, 11),
(13, 13),
(14, 7),
(15, 5),
(16, 6),
(17, 4),
(18, 14),
(19, 9),
(20, 5),
(21, 1),
(22, 3),
(23, 10),
(24, 15),
(25, 6),
(26, 9),
(27, 13),
(28, 14),
(29, 7),
(30, 4);

-- Sample Subscriptions (users subscribe to sessions)
INSERT INTO "Subscription" ("user_id", "session_id") VALUES
(2, 1),
(4, 2),
(7, 3),
(9, 4),
(11, 5),
(13, 6),
(15, 7),
(17, 8),
(19, 9),
(20, 10);

-- Sample Reviews
INSERT INTO "Review" ("id", "session_id", "user_id", "rating", "comment", "date") VALUES
(1, 1, 2, 5, 'Excellent tutor!', '2025-05-01 10:15:00'),
(2, 2, 4, 4, 'Very helpful session.', '2025-05-02 14:30:00'),
(3, 3, 7, 3, 'A bit too fast-paced.', '2025-05-03 09:45:00'),
(4, 4, 9, 5, 'Loved the practical examples.', '2025-05-04 11:20:00'),
(5, 5, 11, 4, 'Great for beginners.', '2025-05-05 13:10:00'),
(6, 6, 13, 5, 'Very interactive.', '2025-05-06 15:00:00'),
(7, 7, 15, 4, 'Enjoyed it.', '2025-05-07 16:45:00'),
(8, 8, 17, 5, 'Learned a lot!', '2025-05-08 18:30:00'),
(9, 9, 19, 3, 'Could be more structured.', '2025-05-09 12:00:00'),
(10, 10, 20, 4, 'Fun and informative.', '2025-05-10 17:15:00');

-- Transactions (added via triggers)



-- Sample Messages
INSERT INTO "Message" ("sender_id", "receiver_id", "message") 
VALUES (1, 2, 'Hello, I am interested in your session on calculus!');


