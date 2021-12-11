# chirper

## Navigation
 - [Setup](##setup)
 - [Run the WebApp](##run-the-webapp)
 - [Webpages](##webpages)
 - *No fixed header-linking in README file, please use `Ctrl + F` to search.*

## Setup

1. In a browser, navigate to the [XAMPP installation page] (https://www.apachefriends.org/index.html). Select the installation for your machine and go through the installation process.

![xampp-install-page.png](images/xampp-install-page.png)

2. After installation is finished, run XAMPP as an administrator. The control panel will appear.

![xampp-control-panel.png](images/xampp-control-panel.png)

3. Click on the `Config` button, and ensure that `Apache`, `MySQL`, `Enable Tomcat output window`, and `Check default ports on startup` are checkmarked here.

![xampp-config-1.png](images/xampp-config-1.png)

4. Click on the `Service and Port Settings` button, and ensure that in the `Apache` tab, the port is set to 80, and in the `MySQL` tab, the port is set to 3306. Save all the configuration setting changes.

![xampp-config-2-Apache.png](images/xampp-config-2-Apache.png)
![xampp-config-2-MySQL.png](images/xampp-config-2-MySQL.png)

5. Test that the configuration changes are saved and that XAMPP is running correctly, click the `Start` button for the `Apache` and `MySQL` services, and in a browser enter either `localhost` or `127.0.0.1` as a URL.

![xampp-control-panel-running.png](images/xampp-control-panel-running.png)
![localhost-1.png](images/localhost-1.png)
![localhost-2.png](images/localhost-2.png)

## Run the WebApp

1. Run XAMPP as an administrator.

2. Clone this repository into the `xampp\htdocs` folder.

3. In the control panel, click on the `Shell` button to open the MySQL shell.

4. Log into the MySQL shell by entering the following commands:

```
mysql -u root –p
`enter`
```

5. Run each command in the [Chirper Database Setup file](chirper-db-setup.sql), then exit the terminal by typing in `exit`.

6. In a browser, open [http://localhost/chirper/chirper/signup.php](http://localhost/chirper/chirper/signup.php) to access the application on localhost.

## Webpages

1. The application starts at the `Signup` page, where new users can create an account.

![page-signup.png](images/page-signup.png)

2. Once the user signs up, they are able to continue to the `Home` page.

![page-signup-complete.png](images/page-signup-complete.png)

3. The user can view their user information in the `Settings` page.

![page-settings.png](images/page-settings.png)

4. Users can change their information by clicking the button at the bottom of the page, and fill out the form.

![page-settings-change-data-form.png](images/page-settings-change-data-form.png)

5. Submitting the form returns the user to the `Settings` page, which displays the updated user information.

![page-settings-after-changing-user-data.png](images/page-settings-after-changing-user-data.png)

6. Going to the Profile page displays the user's profile, which will be empty because the user did not create any posts yet.

![page-profile.png](images/page-profile.png)

7. 

![](images/)