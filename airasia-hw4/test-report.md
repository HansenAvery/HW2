| Test ID | Test                    | Test Steps and Input                                                  | Expected Result                               |  Actual Result | Status |
| T01 | Validation test harness     | Run the provided validation test harness using the required command. | All validation checks complete successfully. | All validation checks complete successfully. | [Pass] |

| T02 | View Gift Card List         | Navigate to `card-list.php`. | A list of existing Gift Cards displays correctly.                                      | A list of existing Gift Cards displays correctly.  | [Pass] |

| T03 | View Gift Card Details      | Select an existing Gift Card from the list. | The selected Gift Card's details display correctly.                     | The selected Gift Card's details display correctly.   | [Pass] |

| T04 | Add Gift Card               | Navigate to the Add Gift Card page and submit valid information for a new Gift Card. | The new Gift Card is saved to the database and appears in the list. | The new Gift Card is saved to the database and appears in the list. | [Pass] |
| T05 | Update Gift Card            | Select an existing Gift Card, change one or more fields, and save the changes. | The updated information is saved and displayed correctly. | The updated information is saved and displayed correctly. | [Pass] |

| T06 | Delete Gift Card            | Select an existing Gift Card and confirm its deletion. | The Gift Card is removed from the database and no longer appears in the list. | The Gift Card is removed from the database and no longer appears in the list. | [Pass] |

| T07 | Invalid or altered input handling | Attempt to submit invalid or altered Gift Card input, such as missing required fields or an invalid value. | The application rejects invalid input and does not save an invalid record. | The application rejects invalid input and does not save an invalid record. | [Pass] |

| T08 | Invalid Gift Card identifier handling | Navigate to a Gift Card details, update, or delete page using a nonexistent or invalid Gift Card ID. | The application handles the invalid identifier gracefully without displaying another record or causing an application error. | The application handles the invalid identifier gracefully without displaying another record or causing an application error. | [Pass] |


Test ID	    Test	            Expected result                                                                 Actual Result                              Status                                                        
T09	       Admin login	        Admin can log in with bsmith and mysecret.              Admin can log in with bsmith and mysecret.                          PASS
T10	       Customer login	    Customer can log in with pjones and acrobat.            Customer can log in with pjones and acrobat.                        PASS
T11	        Invalid login	    Login fails safely with an incorrect username or password.      Login fails safely with an incorrect username or password.  PASS
T12	        Unauthenticated     page access	A user who is not logged in is redirected to login.php. page access	A user who is not logged in is redirected to login.php. PASS
T13	        Customer attempts    Admin page access	The Customer is denied access to an Admin only page.    The Customer is denied access to an Admin only page.    PASS  
T14	        Add Customer	     Admin creates a new customer and the stored password is hashed.    Admin creates a new customer and the stored password is hashed.     PASS
T15	        Successful redemption	A REDEMPTION record is created and the Customer’s points decrease by the required amount.   A REDEMPTION record is created and the Customer’s points decrease by the required amount.   PASS
T16	        Insufficient point redemption	No REDEMPTION record is created and the Customer’s points do not change.    No REDEMPTION record is created and the Customer’s points do not change.    PASS
