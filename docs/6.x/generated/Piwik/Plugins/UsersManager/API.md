<small>Piwik\Plugins\UsersManager\</small>

API
===

The UsersManager API lets you Manage Users and their permissions to access specific websites.

You can create users via "addUser", update existing users via "updateUser" and delete users via "deleteUser".
There are many ways to list users based on their login "getUser" and "getUsers", their email "getUserByEmail",
or which users have permission (view or admin) to access the specified websites "getUsersWithSiteAccess".

Existing Permissions are listed given a login via "getSitesAccessFromUser", or a website ID via "getUsersAccessFromSite",
or you can list all users and websites for a given permission via "getUsersSitesFromAccess". Permissions are set and updated
via the method "setUserAccess".
See also the documentation about <a href='https://matomo.org/docs/manage-users/' rel='noreferrer' target='_blank'>Managing Users</a> in Matomo.

Methods
-------

The class defines the following methods:

- [`getInstance()`](#getinstance) &mdash; Returns the singleton instance for the derived class. Inherited from [`API`](../../../Piwik/Plugin/API.md)
- [`confirmCurrentUserPassword()`](#confirmcurrentuserpassword) &mdash; Verifies that the given password matches the current user's password, and throws if it is empty or wrong. Inherited from [`API`](../../../Piwik/Plugin/API.md)

<a name="getinstance" id="getinstance"></a>
<a name="getInstance" id="getInstance"></a>
### `getInstance()`

Returns the singleton instance for the derived class. If the singleton instance
has not been created, this method will create it.

#### Signature

- It returns a [`API`](../../../Piwik/Plugin/API.md) value.

<a name="confirmcurrentuserpassword" id="confirmcurrentuserpassword"></a>
<a name="confirmCurrentUserPassword" id="confirmCurrentUserPassword"></a>
### `confirmCurrentUserPassword()`

Verifies that the given password matches the current user's password, and throws if it is empty or wrong.

Does nothing when the `Login.userRequiresPasswordConfirmation` event disables the confirmation for the user.

#### Signature

-  It accepts the following parameter(s):
    - `$passwordConfirmation` (`string`) &mdash;
       The password entered by the user.
- It does not return anything or a mixed result.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

