@local @local_dttutor @javascript
Feature: Daily quota of questions to the tutor
  In order to keep the AI spend of each person bounded
  As an administrator
  I need a question over the daily quota of a user in a course to be refused with a notice

  Background:
    Given the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Grace     | Hopper   | student1@example.com |
      | student2 | Alan      | Turing   | student2@example.com |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
      | student2 | C1     | student |
    And the following config values are set as admin:
      | enabled | 1 | local_dttutor |
    And the following "local_dttutor > ai providers" exist:
      | enabled |
      | 1       |
    # A stub of the AI service served by this test site answers: nothing leaves it.
    And the tutor is served by the local AI service stub
    And the following "local_dttutor > course settings" exist:
      | course | enabled |
      | C1     | 1       |

  Scenario: The question over the quota is refused and a second account is still answered
    Given the following config values are set as admin:
      | maxdailymessages | 1 | local_dttutor |
    And I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "First question"
    And I click on "[data-action='send-message']" "css_element"
    And I should see "Answer from the test service." in the "[data-region='tutor-ia-messages']" "css_element"
    When I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "Second question"
    And I click on "[data-action='send-message']" "css_element"
    Then I should see "You have reached today's limit of 1 questions to the tutor in this course." in the ".tutor-ia-error-modal" "css_element"
    And I log out
    And I am on the "Course 1" course page logged in as "student2"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "My first question"
    And I click on "[data-action='send-message']" "css_element"
    And I should see "Answer from the test service." in the "[data-region='tutor-ia-messages']" "css_element"
    And ".tutor-ia-error-modal" "css_element" should not exist

  Scenario: The message over the cap of a conversation is refused and a new conversation is answered
    Given the following config values are set as admin:
      | maxconversationmessages | 1 | local_dttutor |
    And I am on the "Course 1" course page logged in as "student1"
    And I click on "[data-action='tutor-ia-toggle']" "css_element"
    And I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "First question"
    And I click on "[data-action='send-message']" "css_element"
    And I should see "Answer from the test service." in the "[data-region='tutor-ia-messages']" "css_element"
    When I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "Second question"
    And I click on "[data-action='send-message']" "css_element"
    Then I should see "This conversation has reached its limit of 1 messages." in the ".tutor-ia-error-modal" "css_element"
    # The refusal leaves the chat ready: the new conversation it asks for can be started and used.
    And I click on "Close" "button" in the ".modal.show" "css_element"
    And I click on "[data-action='new-conversation']" "css_element"
    And I should not see "First question" in the "[data-region='tutor-ia-messages']" "css_element"
    And I set the field with xpath "//textarea[@data-region='tutor-ia-input']" to "Third question"
    And I click on "[data-action='send-message']" "css_element"
    And I should see "Answer from the test service." in the "[data-region='tutor-ia-messages']" "css_element"
