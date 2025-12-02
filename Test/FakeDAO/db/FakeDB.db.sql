BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS "constitutes" (
	"IDSkill"	INTEGER NOT NULL,
	"IDLesson"	INTEGER NOT NULL,
	"note"	TEXT DEFAULT 'Non évalué' CHECK("note" IN ('Non évalué', 'Non acquis', 'Partiellement acquis', 'Presque acquis', 'Acquis', 'Parfaitement acquis')),
	PRIMARY KEY("IDSkill","IDLesson"),
	FOREIGN KEY("IDLesson") REFERENCES "lessons"("IDLesson"),
	FOREIGN KEY("IDSkill") REFERENCES "skills"("IDSkill")
);
CREATE TABLE IF NOT EXISTS "feedbacks" (
	"IDFeedback"	INTEGER,
	"IDUser"	INTEGER,
	"IDLesson"	INTEGER NOT NULL,
	"Commentary"	TEXT,
	"date_last_modification"	DATETIME,
	"date_creation"	DATETIME NOT NULL,
	PRIMARY KEY("IDFeedback" AUTOINCREMENT),
	FOREIGN KEY("IDLesson") REFERENCES "lessons"("IDLesson"),
	FOREIGN KEY("IDUser") REFERENCES "users"("IDUser")
);
CREATE TABLE IF NOT EXISTS "lessons" (
	"IDLesson"	INTEGER,
	"IDApprentice"	INTEGER NOT NULL,
	"IDMonitor"	INTEGER NOT NULL,
	"start_date"	DATETIME NOT NULL,
	PRIMARY KEY("IDLesson" AUTOINCREMENT),
	FOREIGN KEY("IDApprentice") REFERENCES "users"("IDUser"),
	FOREIGN KEY("IDMonitor") REFERENCES "users"("IDUser")
);
CREATE TABLE IF NOT EXISTS "reservations" (
	"IDApprentice"	INTEGER NOT NULL,
	"IDMonitor"	INTEGER NOT NULL,
	"start_date"	DATE,
	"commentaire"	TEXT,
	PRIMARY KEY("IDApprentice","IDMonitor"),
	FOREIGN KEY("IDApprentice") REFERENCES "users"("IDUser"),
	FOREIGN KEY("IDMonitor") REFERENCES "users"("IDUser")
);
CREATE TABLE IF NOT EXISTS "skills" (
	"IDSkill"	INTEGER,
	"category"	TEXT NOT NULL CHECK("category" IN ('Connaitre et maitriser son véhicule', 'Appréhender la route', 'Partager la route avec les autres usagers')),
	"title"	TEXT NOT NULL CHECK("title" IN ('Savoir s’installer et assurer la sécurité à bord', 'Effectuer les vérifications du véhicule', 'Connaitre et utiliser les commandes', 'Prendre l’information', 'Adapter son allure aux circonstances', 'Appliquer la réglementation', 'Communiquer avec les autres usagers', 'Partager la chaussée', 'Maintenir des espaces de sécurité')),
	PRIMARY KEY("IDSkill" AUTOINCREMENT)
);
CREATE TABLE IF NOT EXISTS "users" (
	"IDUser"	INTEGER,
	"first_name"	VARCHAR(50) NOT NULL,
	"last_name"	VARCHAR(50) NOT NULL,
	"username"	VARCHAR(50) NOT NULL,
	"password"	VARCHAR(50) NOT NULL,
	"grade"	TEXT NOT NULL CHECK("grade" IN ('ADMIN', 'MONITOR', 'APPRENTICE')),
	PRIMARY KEY("IDUser" AUTOINCREMENT)
);
INSERT INTO "feedbacks" VALUES (1,3,1,'Il est bon','2024-11-19 18:52:10','2024-11-19 18:51:50');
INSERT INTO "lessons" VALUES (1,3,2,'2024-11-19 18:51:10');
INSERT INTO "users" VALUES (1,'John','Doe','johnDoe','bob','ADMIN');
INSERT INTO "users" VALUES (2,'Guy','Don','guyDon','guigui','MONITOR');
INSERT INTO "users" VALUES (3,'Ron','Flex','ronFlex','flexRond','APPRENTICE');
COMMIT;
