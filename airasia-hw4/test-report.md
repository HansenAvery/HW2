| Test ID | Test                    | Test Steps and Input                                                  | Expected Result                               |  Actual Result | Status |
| T01 | Validation test harness     | Run the provided validation test harness using the required command. | All validation checks complete successfully. | All validation checks complete successfully. | [Pass] |

| T02 | View Gift Card List         | Navigate to `card-list.php`. | A list of existing Gift Cards displays correctly.                                      | A list of existing Gift Cards displays correctly.  | [Pass] |

| T03 | View Gift Card Details      | Select an existing Gift Card from the list. | The selected Gift Card's details display correctly.                     | The selected Gift Card's details display correctly.   | [Pass] |

| T04 | Add Gift Card               | Navigate to the Add Gift Card page and submit valid information for a new Gift Card. | The new Gift Card is saved to the database and appears in the list. | The new Gift Card is saved to the database and appears in the list. | [Pass] |
| T05 | Update Gift Card            | Select an existing Gift Card, change one or more fields, and save the changes. | The updated information is saved and displayed correctly. | The updated information is saved and displayed correctly. | [Pass] |

| T06 | Delete Gift Card            | Select an existing Gift Card and confirm its deletion. | The Gift Card is removed from the database and no longer appears in the list. | The Gift Card is removed from the database and no longer appears in the list. | [Pass] |

| T07 | Invalid or altered input handling | Attempt to submit invalid or altered Gift Card input, such as missing required fields or an invalid value. | The application rejects invalid input and does not save an invalid record. | The application rejects invalid input and does not save an invalid record. | [Pass] |

| T08 | Invalid Gift Card identifier handling | Navigate to a Gift Card details, update, or delete page using a nonexistent or invalid Gift Card ID. | The application handles the invalid identifier gracefully without displaying another record or causing an application error. | The application handles the invalid identifier gracefully without displaying another record or causing an application error. | [Pass] |


