-- A6: Benutzergruppen
-- Tabelle, die den Wert in users.user_account_type mit einem Namen versieht.
-- 1 = Gast, 2 = User, 7 = Admin, 3-6 sind frei fuer zukuenftige Gruppen.

CREATE TABLE IF NOT EXISTS `huge`.`user_groups` (
 `group_id` tinyint(1) NOT NULL COMMENT 'entspricht users.user_account_type',
 `group_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Anzeigename der Gruppe',
 PRIMARY KEY (`group_id`),
 UNIQUE KEY `group_name` (`group_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Benutzergruppen';

INSERT INTO `huge`.`user_groups` (`group_id`, `group_name`) VALUES
  (1, 'Gast'),
  (2, 'User'),
  (7, 'Admin');

-- Fremdschluessel: ein User kann nur einer existierenden Gruppe zugeordnet sein
ALTER TABLE `huge`.`users`
  ADD CONSTRAINT `fk_users_user_groups`
  FOREIGN KEY (`user_account_type`) REFERENCES `huge`.`user_groups` (`group_id`)
  ON UPDATE CASCADE;
