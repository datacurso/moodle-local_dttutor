@local @local_dttutor @javascript
Feature: Opening and closing the chat panel
  In order to ask the tutor about my course
  As a student
  I need to open the panel, see who is answering me and close it again

  Background:
    Given the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Grace     | Hopper   | student1@example.com |
      | teacher1 | Ada       | Lovelace | teacher1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | student1 | C1     | student        |
      | teacher1 | C1     | editingteacher |
    And the following config values are set as admin:
      | enabled        | 1                                                  | local_dttutor |
      | tutorname      | Tutor of {coursename}                              | local_dttutor |
      | welcomemessage | Hello {firstname}, I am {teachername}. Ask me away. | local_dttutor |
    And the following "local_dttutor > ai providers" exist:
      | enabled |
      | 1       |
    And the following "local_dttutor > course settings" exist:
      | course | enabled |
      | C1     | 1       |

  @MDL-E2E-002 @MDL-E2E-014
  Scenario: The panel opens with the configured identity and the welcome message
    Given I am on the "Course 1" course page logged in as "student1"
    When I click on "[data-action='tutor-ia-toggle']" "css_element"
    Then ".tutor-ia-drawer.show" "css_element" should exist
    And I should see "Tutor of Course 1" in the ".tutor-ia-drawer-header" "css_element"
    And I should see "Student" in the ".tutor-ia-role" "css_element"
    And I should see "Hello Grace, I am Ada Lovelace. Ask me away." in the ".tutor-ia-drawer" "css_element"

  @MDL-E2E-002
  Scenario: The panel closes with its own button
    Given I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-drawer.show" "css_element" should exist
    When I click on ".tutor-ia-close-button" "css_element"
    Then ".tutor-ia-drawer.show" "css_element" should not exist

  @MDL-E2E-002
  Scenario: The panel closes with a second click on the floating button
    Given I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-drawer.show" "css_element" should exist
    When I click on "[data-action='tutor-ia-toggle']" "css_element"
    Then ".tutor-ia-drawer.show" "css_element" should not exist

  @MDL-E2E-002
  Scenario: The panel on the left closes with a second click on the floating button
    Given the following config values are set as admin:
      | avatar_position_data | {"preset":"left","x":"2rem","y":"6rem","drawerside":"left","xref":"left","yref":"bottom"} | local_dttutor |
    And I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-drawer-left.show" "css_element" should exist
    When I click on "[data-action='tutor-ia-toggle']" "css_element"
    Then ".tutor-ia-drawer.show" "css_element" should not exist

  @MDL-E2E-002
  Scenario: The floating button gives way to the panel on a narrow screen
    Given I am on the "Course 1" course page logged in as "student1"
    And I change viewport size to "mobile"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And "[data-action='tutor-ia-toggle']" "css_element" should not be visible
    When I click on ".tutor-ia-close-button" "css_element"
    Then ".tutor-ia-drawer.show" "css_element" should not exist
    And "[data-action='tutor-ia-toggle']" "css_element" should be visible

  @MDL-E2E-002
  Scenario: The panel closes with the escape key
    Given I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-drawer.show" "css_element" should exist
    When I press the escape key
    Then ".tutor-ia-drawer.show" "css_element" should not exist

  @MDL-E2E-002
  Scenario: The header tells a teacher apart from a student
    Given I am on the "Course 1" course page logged in as "teacher1"
    When I click on "[data-action='tutor-ia-toggle']" "css_element"
    Then I should see "Teacher" in the ".tutor-ia-role" "css_element"

  @MDL-E2E-019 @MDL-E2E-020
  Scenario: The new conversation button empties what is on screen
    Given the following "local_dttutor > conversations" exist:
      | user     | course | remotesessionid |
      | student1 | C1     | behat-session   |
    And I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-notice" "css_element" should exist
    When I click on "[data-action='new-conversation']" "css_element"
    Then ".tutor-ia-notice" "css_element" should not exist
    And "[data-region='tutor-ia-welcome']" "css_element" should exist

  @MDL-UNIT-011
  Scenario: An empty message is never sent
    Given I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    When I click on "[data-action='send-message']" "css_element"
    Then ".tutor-ia-message.user" "css_element" should not exist

  @MDL-E2E-002
  Scenario: The chat panel and the messaging drawer are not open at the same time
    Given I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And ".tutor-ia-drawer.show" "css_element" should exist
    When I open messaging
    Then ".tutor-ia-drawer.show" "css_element" should not exist
