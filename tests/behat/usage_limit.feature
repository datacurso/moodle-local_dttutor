@local @local_dttutor
Feature: Usage limit of the tutor
  In order to keep the questions sent to the AI service under control
  As an administrator
  I need each user to reach the limit of the tutor alone, and to be warned when nothing limits it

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

  Scenario: A student who fills a conversation does not limit another student
    Given the tutor accepts "3" messages per conversation
    And "student1" has a tutor conversation in "C1"
    And "student2" has a tutor conversation in "C1"
    When "student1" sends "4" questions to the tutor in "C1"
    And "student2" sends "3" questions to the tutor in "C1"
    Then the tutor should answer the first "3" questions of "student1"
    And the tutor should refuse question "4" of "student1" because the conversation is full
    And the tutor should answer every question of "student2"

  Scenario: The settings of the tutor show no warning while the limits of the provider are on
    Given the Datacurso AI provider has the request limits
    When I log in as "admin"
    And I navigate to "Plugins > Local plugins > Tutor AI" in site administration
    Then I should not see "No limit bounds the questions a user can send to the tutor"

  Scenario: The settings of the tutor warn when both limits of the provider are off
    Given the Datacurso AI provider has the request limits
    And the following config values are set as admin:
      | ratelimit_local_dttutor_requests_enable          | 0 | aiprovider_datacurso |
      | ratelimit_local_dttutor_messages_requests_enable | 0 | aiprovider_datacurso |
    When I log in as "admin"
    And I navigate to "Plugins > Local plugins > Tutor AI" in site administration
    Then I should see "No limit bounds the questions a user can send to the tutor"
    And I should see "settings of the tutor in the provider"

  Scenario: The settings of the tutor warn when the message limit is off and conversations have no cap
    Given the Datacurso AI provider has the request limits
    And the following config values are set as admin:
      | ratelimit_local_dttutor_messages_requests_enable | 0 | aiprovider_datacurso |
      | maxconversationmessages                          | 0 | local_dttutor        |
    When I log in as "admin"
    And I navigate to "Plugins > Local plugins > Tutor AI" in site administration
    Then I should see "every conversation accepts any number of messages"

  Scenario: The security report warns when nothing limits the tutor
    Given the Datacurso AI provider has the request limits
    And the following config values are set as admin:
      | ratelimit_local_dttutor_requests_enable          | 0 | aiprovider_datacurso |
      | ratelimit_local_dttutor_messages_requests_enable | 0 | aiprovider_datacurso |
    When I log in as "admin"
    And I navigate to "Reports > Security checks" in site administration
    Then I should see "No limit bounds the questions a user can send to the Tutor AI."
