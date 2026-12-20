"""Run in the project root with PHP, Composer dependencies and Python 3."""
import subprocess
from pathlib import Path
from tempfile import TemporaryDirectory

source = Path("src/ContactData.php").read_text(encoding="utf-8")
changes = {
    "no_trim": ("trim($input['email'])", "$input['email']"),
    "no_lowercase": ("mb_strtolower(trim($input['email']))", "trim($input['email'])"),
    "ascii_only": ("mb_strtolower", "strtolower"),
    "discard_phone_with_email": ("if (isset($input['email'])) {",
                                 "if (isset($input['email'])) { unset($input['phone']);"),
    "empty_result": ("return $input;", "return [];"),
}


def run(file):
    return subprocess.run(
        ["php", "vendor/bin/phpunit", "--do-not-cache-result", "--bootstrap",
         str(file), "tests/ContactDataTest.php"], capture_output=True, text=True
    )


with TemporaryDirectory() as folder:
    file = Path(folder) / "ContactData.php"
    file.write_text(source, encoding="utf-8")
    run(file).check_returncode()
    print("mutation,result")
    for name, (old, new) in changes.items():
        if source.count(old) != 1:
            raise ValueError(f"Check mutation {name}")
        file.write_text(source.replace(old, new), encoding="utf-8")
        result = run(file)
        if result.returncode == 1 and "FAILURES!" in result.stdout:
            print(name, "killed", sep=",")
        else:
            result.check_returncode()
            print(name, "survived", sep=",")
