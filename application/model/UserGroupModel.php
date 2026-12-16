<?php

/**
 * Class UserGroupModel
 *
 * A6: Liest die Benutzergruppen aus der Tabelle user_groups.
 * Die group_id entspricht dem Feld users.user_account_type.
 */
class UserGroupModel
{
    /**
     * Liefert alle Gruppen, sortiert nach ID
     *
     * @return array Objekte mit group_id und group_name
     */
    public static function getAllGroups()
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id, group_name FROM user_groups ORDER BY group_id");
        $query->execute();

        $groups = $query->fetchAll();
        array_walk_recursive($groups, 'Filter::XSSFilter');

        return $groups;
    }

    /**
     * Prueft, ob eine Gruppe mit dieser ID existiert
     *
     * @param int $groupId
     * @return bool
     */
    public static function groupExists($groupId)
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id FROM user_groups WHERE group_id = :group_id LIMIT 1");
        $query->execute(array(':group_id' => $groupId));

        return $query->rowCount() == 1;
    }
}
